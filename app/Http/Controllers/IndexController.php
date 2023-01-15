<?php

namespace App\Http\Controllers;


use App\Models\Contract;
use App\Models\CurrencyRate;
use App\Models\Invoice;
use App\Models\InvoiceBatch;
use App\Models\InvoiceLine;
use App\Services\InvoiceService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;

class IndexController extends Controller
{
    public function index(Request $request)
    {
        $contractArgument = $request->get('contract');

        $contract = Contract::query()->find($contractArgument);

        if (!$contract instanceof Contract) {
            dd(__('Contract :contract was not found', ['contract' => $contractArgument]));
        }

        try {
            $submittedIssueDate = Carbon::parse($request->get('issue-date', now()->subDay()->toDateString()));
        } catch (\Exception $exception) {
            dd($exception->getMessage());
        }

        if ($request->get('due-date')) {
            try {
                $dueDate = Carbon::parse($request->get('due-date'));
            } catch (\Exception $exception) {
                dd($exception->getMessage());
            }
        } else {
            $dueDate = clone $submittedIssueDate;
            $dueDate->addDays($contract->invoice_due_date ?? 1);
        }

        $qty = (int)$request->get('qty', 168);

        $rate = 1;

        if ($contract->currency) {
            $rate = CurrencyRate::getExchangeRate($submittedIssueDate, $contract->currency);
        }

        /** @var InvoiceBatch $invoiceBatch */
        $invoiceBatch = InvoiceBatch::query()->findOrFail($request->get('invoice-batch'));

        $unitPrice = $contract->item_price * $rate;
        $valueWithoutTaxInLocalCurrency = $qty * $unitPrice;
        $valueWithoutTaxInContractCurrency = $qty * $contract->item_price;
        $tax = $contract->tax?->rate;
        $totalTaxInContractCurrency = $tax / 100 * $valueWithoutTaxInContractCurrency;
        $totalTaxInLocalCurrency = $tax / 100 * $valueWithoutTaxInLocalCurrency;

        $lang = $request->get('lang', App::getLocale());
        $productName = $request->get('product', $contract->default_item_text);
        $invoiceNumber = InvoiceService::getNextNumber($contract->supplier, $invoiceBatch);
        if ($request->has('save')) {

            DB::beginTransaction();
            $invoice = Invoice::query()->where('supplier_id', $contract->supplier->id)->where('batch_id', $invoiceBatch->id)->where('number', $invoiceNumber)->first();

            if ($invoice instanceof Invoice) {
                $invoiceLines = $invoice->invoice_lines;
            } else {
                $invoice = new Invoice();
            }

            $invoice->fill([
                'supplier_id' => $contract->supplier->id,
                'customer_id' => $contract->customer->id,
                'currency_id' => $contract->currency->id,
                'batch_id' => $invoiceBatch->id,
                'lang' => $lang,
                'number' => $invoiceNumber,
                'issue_date' => $submittedIssueDate,
                'due_date' => $dueDate,
                'total' => $totalTaxInContractCurrency + $valueWithoutTaxInContractCurrency,
                'total_items_tax_inc' => $totalTaxInContractCurrency + $valueWithoutTaxInContractCurrency,
                'total_items_tax_exc' => $valueWithoutTaxInContractCurrency,
                'total_tax_inc' => $totalTaxInContractCurrency + $valueWithoutTaxInContractCurrency,
                'total_tax_exc' => $valueWithoutTaxInContractCurrency,

            ]);

            try {
                $invoice->saveOrFail();
            } catch (\Throwable $e) {
                DB::rollBack();
                dd($e);
            }

            if (!empty($invoiceLines)) {
                foreach ($invoiceLines as $invoiceLine) {
                    $invoiceLine->fill([
                        'invoice_id' => $invoice->id,
                        'tax_id' => $contract->tax?->id,
                        'name' => $productName,
                        'price_tax_inc' => $totalTaxInContractCurrency,
                        'price_tax_exc' => $valueWithoutTaxInContractCurrency,
                        'quantity' => $qty,
                        'um' => $contract->monetary_unit,
                    ]);

                    try {
                        $invoiceLine->saveOrFail();
                    } catch (\Throwable $e) {
                        DB::rollBack();
                        dd($e);
                    }
                }
            } else {
                $invoiceLine = new InvoiceLine();
                $invoiceLine->fill([
                    'invoice_id' => $invoice->id,
                    'tax_id' => $contract->tax?->id,
                    'name' => $productName,
                    'price_tax_inc' => $totalTaxInContractCurrency,
                    'price_tax_exc' => $valueWithoutTaxInContractCurrency,
                    'quantity' => $qty,
                    'um' => $contract->monetary_unit,
                ]);

                try {
                    $invoiceLine->saveOrFail();
                } catch (\Throwable $e) {
                    DB::rollBack();
                    dd($e);
                }
            }

            DB::commit();
        }

        $params = [
            'id' => $invoiceNumber,
            'batch' => $invoiceBatch->batch,
            'defaultCurrencyDiffersFromLocal' => $contract->defaultCurrencyDiffersFromLocal(),
            'tax' => $tax,
            'defaultLanguage' => $lang,
            'multiCurrency' => true,
            'currency' => $contract->currency,
            'invoiceDefaultCurrency' => $contract->invoiceDefaultCurrency,
            'currencyRate' => $rate,
            'issueDate' => $submittedIssueDate->toDateString(),
            'dueDate' => $dueDate->toDateString(),
            'supplier' => $contract->supplier,
            'customer' => $contract->customer,
            'print' => false,
            'totalTaxInLocalCurrency' => displayPrice($totalTaxInLocalCurrency),
            'totalTaxInContractCurrency' => displayPrice($totalTaxInContractCurrency, $contract->currency->code),
            'totalInLocalCurrency' => displayPrice($valueWithoutTaxInLocalCurrency + $totalTaxInLocalCurrency),
            'totalInContractCurrency' => displayPrice($totalTaxInContractCurrency + $valueWithoutTaxInContractCurrency,
                $contract->currency->code),
            'products' => [
                [
                    'name' => $productName,
                    'qty' => $qty,
                    'um' => $contract->monetary_unit,
                    'unitPriceContract' => displayPrice($contract->item_price, $contract->currency->code),
                    'unitPriceLocal' => displayPrice($unitPrice),
                    'valueWithoutTaxInLocalCurrency' => displayPrice($valueWithoutTaxInLocalCurrency),
                    'valueWithoutTaxInContractCurrency' => displayPrice($valueWithoutTaxInContractCurrency,
                        $contract->currency->code),
                    'vat' => $tax,
                    'totalTaxInLocalCurrency' => displayPrice($totalTaxInLocalCurrency),
                    'totalTaxInContractCurrency' => displayPrice($totalTaxInContractCurrency,
                        $contract->currency->code),
                ],
            ],
        ];

        $view = 'invoice';
        if ($params['defaultLanguage'] !== App::getLocale()) {
            $view = 'invoice-'.$params['defaultLanguage'];
        }

        return view($view, $params);
    }
}
