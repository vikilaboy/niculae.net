<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use App\Models\CurrencyRate;
use App\Models\Invoice;
use App\Models\InvoiceBatch;
use App\Services\InvoiceService;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Throwable;

class IndexController extends Controller
{
    /**
     * @throws Throwable
     */
    public function index(Request $request)
    {
        /** @var Contract $contract */
        $contract = Contract::query()->findOrFail($request->get('contract'));

        try {
            $issueDate = Carbon::parse($request->get('issue-date', now()->subDay()->toDateString()));
        } catch (Exception $exception) {
            dd($exception->getMessage());
        }

        if ($request->get('due-date')) {
            try {
                $dueDate = Carbon::parse($request->get('due-date'));
            } catch (Exception $exception) {
                dd($exception->getMessage());
            }
        } else {
            $dueDate = clone $issueDate;
            $dueDate->addDays($contract->invoice_due_date ?? 1);
        }

        $qty = (int)$request->get('qty', 168);
        $status = $request->get('status', Invoice::STATUS_CREATED);
        $rate = 1;

        if ($contract->currency) {
            $rate = CurrencyRate::getExchangeRate($issueDate, $contract->currency);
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
            $invoice = InvoiceService::create($contract, $issueDate, $dueDate, $invoiceBatch, $lang, $productName, $invoiceNumber,
                $qty, $status);

            return redirect()->route('invoice.show', ['invoice' => $invoice, 'contract' => $contract]);
        }

        $params = [
            'id' => $invoiceNumber,
            'batch' => $invoiceBatch->batch,
            'isLocalCurrency' => !$contract->defaultCurrencyDiffersFromLocal(),
            'defaultCurrencyDiffersFromLocal' => $contract->defaultCurrencyDiffersFromLocal(),
            'tax' => $tax,
            'defaultLanguage' => $lang,
            'multiCurrency' => true,
            'currency' => $contract->currency,
            'invoiceDefaultCurrency' => $contract->invoiceDefaultCurrency,
            'currencyRate' => $rate,
            'issueDate' => $issueDate->toDateString(),
            'dueDate' => $dueDate->toDateString(),
            'supplier' => $contract->supplier,
            'customer' => $contract->customer,
            'print' => false,
            'status' => $status,

            'subtotalInLocalCurrency' => displayPrice($valueWithoutTaxInLocalCurrency / 100),
            'subtotalInContractCurrency' => displayPrice($valueWithoutTaxInContractCurrency / 100, $contract->currency->code),

            'totalTaxInLocalCurrency' => displayPrice($totalTaxInLocalCurrency / 100),
            'totalTaxInContractCurrency' => displayPrice($totalTaxInContractCurrency / 100, $contract->currency->code),
            'totalInLocalCurrency' => displayPrice($valueWithoutTaxInLocalCurrency / 100 + $totalTaxInLocalCurrency / 100),
            'totalInContractCurrency' => displayPrice($totalTaxInContractCurrency / 100 + $valueWithoutTaxInContractCurrency / 100,
                $contract->currency->code),
            'products' => [
                [
                    'name' => $productName,
                    'qty' => $qty,
                    'um' => $contract->monetary_unit,
                    'unitPriceContract' => displayPrice($contract->item_price / 100, $contract->currency->code),
                    'unitPriceLocal' => displayPrice($unitPrice / 100),
                    'valueWithoutTaxInLocalCurrency' => displayPrice($valueWithoutTaxInLocalCurrency / 100),
                    'valueWithoutTaxInContractCurrency' => displayPrice($valueWithoutTaxInContractCurrency / 100,
                        $contract->currency->code),
                    'vat' => $tax,
                    'totalTaxInLocalCurrency' => displayPrice($totalTaxInLocalCurrency / 100),
                    'totalTaxInContractCurrency' => displayPrice($totalTaxInContractCurrency / 100,
                        $contract->currency->code),
                ],
            ],
        ];

        return view('invoice-'.$params['defaultLanguage'], $params);
    }

    public function show(Invoice $invoice)
    {
        $rate = 1;

        if ($invoice->currency) {
            $rate = CurrencyRate::getExchangeRate($invoice->issue_date, $invoice->currency);
        }

        $totalTaxInContractCurrency = $invoice->total_tax_inc - $invoice->total_tax_exc;

        $contract = Contract::query()
            ->where('supplier_id', $invoice->supplier_id)
            ->where('customer_id', $invoice->customer_id)
            ->firstOrFail();

        $params = [
            'id' => $invoice->number,
            'batch' => $invoice->batch->batch,
            'defaultCurrencyDiffersFromLocal' => $contract->defaultCurrencyDiffersFromLocal(),
            'isLocalCurrency' => $invoice->currency->is_local,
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
            'subtotalInLocalCurrency' => displayPrice($invoice->total_tax_exc * $rate / 100),
            'subtotalInContractCurrency' => displayPrice($invoice->total_tax_exc / 100, $invoice->currency->code),
            'totalTaxInLocalCurrency' => displayPrice($totalTaxInContractCurrency * $rate / 100),
            'totalTaxInContractCurrency' => displayPrice($totalTaxInContractCurrency / 100, $invoice->currency->code),
            'totalInLocalCurrency' => displayPrice($invoice->total * $rate / 100),
            'totalInContractCurrency' => displayPrice($invoice->total / 100, $invoice->currency->code),
        ];

        $lines = $invoice->invoice_lines;

        foreach ($lines as $line) {
            $vatValue = $line->price_tax_inc - $line->price_tax_exc;
            $params['products'][] = [
                'name' => $line->name,
                'qty' => $line->quantity,
                'um' => $line->um,
                'unitPriceContract' => displayPrice($line->price_tax_exc / 100, $invoice->currency->code),
                'unitPriceLocal' => displayPrice($line->price_tax_exc / 100 * $rate),
                'valueWithoutTaxInContractCurrency' => displayPrice($line->price_tax_exc * $line->quantity / 100, $invoice->currency->code),
                'valueWithoutTaxInLocalCurrency' => displayPrice($line->price_tax_exc * $line->quantity * $rate / 100),
                'vat' => $line->tax?->rate,
                'totalTaxInContractCurrency' => displayPrice($vatValue * $line->quantity / 100, $invoice->currency->code),
                'totalTaxInLocalCurrency' => displayPrice($vatValue * $line->quantity * $rate / 100),
            ];
        }

        return view('invoice-'.$invoice->lang, $params);
    }
}
