<?php

namespace App\Http\Controllers;


use App\Models\Contract;
use App\Models\Currency;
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
        $invoiceNumber = $request->get('inv-nr', InvoiceService::getNextNumber($contract->supplier, $invoiceBatch));
        if ($request->has('save')) {

            DB::beginTransaction();

            $invoice = new Invoice();
            $invoice->fill([
                'supplier_id' => $contract->supplier->id,
                'customer_id' => $contract->customer->id,
                'currency_id' => $contract->currency->id,
                'batch_id' => $invoiceBatch->id,
                'lang' => $lang,
                'status' => $request->get('status', Invoice::STATUS_CREATED),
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
            'status' => $request->get('status', Invoice::STATUS_CREATED),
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

    public function show(Invoice $invoice)
    {
        $rate = 1;

        if ($invoice->currency) {
            $rate = CurrencyRate::getExchangeRate($invoice->issue_date, $invoice->currency);
        }
        $params = [
            'id' => $invoice->number,
            'batch' => $invoice->batch->batch,
            'defaultCurrencyDiffersFromLocal' => $invoice->currency->is_local === Currency::IS_LOCAL_NO,
            'tax' => $invoice->invoice_lines->first()->tax?->rate,
            'defaultLanguage' => $invoice->lang,
            'multiCurrency' => true,
            'currency' => $invoice->currency,
            'invoiceDefaultCurrency' => $invoice->currency,
            'currencyRate' => $rate,
            'issueDate' => $invoice->issue_date->toDateString(),
            'dueDate' => $invoice->due_date->toDateString(),
            'supplier' => $invoice->supplier,
            'customer' => $invoice->customer,
            'print' => false,
            'status' => $invoice->status,
            'totalTaxInLocalCurrency' => displayPrice($invoice->total_tax_inc * $rate),
            'totalTaxInContractCurrency' => displayPrice($invoice->total_tax_inc, $invoice->currency->code),
            'totalInLocalCurrency' => displayPrice($invoice->total * $rate),
            'totalInContractCurrency' => displayPrice($invoice->total, $invoice->currency->code),
        ];

        $lines = $invoice->invoice_lines;

        foreach ($lines as $line) {
            $params['products'][] = [
                'name' => $line->name,
                'qty' => $line->quantity,
                'um' => $line->um,
                'unitPriceContract' => displayPrice($line->price_tax_exc, $invoice->currency->code),
                'unitPriceLocal' => displayPrice($line->price_tax_exc * $rate),
                'valueWithoutTaxInLocalCurrency' => displayPrice($line->price_tax_exc * $rate),
                'valueWithoutTaxInContractCurrency' => displayPrice($line->price_tax_exc, $invoice->currency->code),
                'vat' => $line->tax?->rate,
                'totalTaxInLocalCurrency' => displayPrice($line->price_tax_inc * $rate),
                'totalTaxInContractCurrency' => displayPrice($line->price_tax_inc, $invoice->currency->code),
            ];
        }


        $view = 'invoice';

        if ($invoice->lang !== App::getLocale()) {
            $view = 'invoice-'.$invoice->lang;
        }

        return view($view, $params);
    }
}
