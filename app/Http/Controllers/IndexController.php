<?php

namespace App\Http\Controllers;


use App\Models\Contract;
use App\Models\Currency;
use App\Models\CurrencyRate;
use App\Models\InvoiceBatch;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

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
            $rate = $this->getExchangeRate($submittedIssueDate, $contract->currency);
        }

        $invoiceBatch = InvoiceBatch::query()->findOrFail($request->get('invoice-batch'));

        $unitPrice = $contract->item_price * $rate;
        $valueWithoutTaxInLocalCurrency = $qty * $unitPrice;
        $valueWithoutTaxInContractCurrency = $qty * $contract->item_price;
        $tax = $contract->tax?->rate;
        $totalTaxInContractCurrency = $tax / 100 * $valueWithoutTaxInContractCurrency;
        $totalTaxInLocalCurrency = $tax / 100 * $valueWithoutTaxInLocalCurrency;

        //$pdf = PDF::loadView(PdfTemplateService::getBookingInvoiceTemplate(Locale::from($invoice->getLocale())), $invoiceData);
        //
        //$filename = sprintf('%s_%s.pdf', __('admin.labels.receipt'), $bookingId);
        //
        //if ($invoiceData['department']['pdf_on_save'] == 1) {
        //    return $pdf->download($filename);
        //} else {
        //    return $pdf->stream($filename);
        //}

        $params = [
            'id' => $invoiceBatch->starting_with,
            'batch' => $invoiceBatch->batch,
            'defaultCurrencyDiffersFromLocal' => $contract->defaultCurrencyDiffersFromLocal(),
            'tax' => $tax,
            'defaultLanguage' => $request->get('lang', App::getLocale()),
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
            'totalInContractCurrency' => displayPrice($totalTaxInContractCurrency + $valueWithoutTaxInContractCurrency, $contract->currency->code),
            'products' => [
                [
                    'name' => $contract->default_item_text,
                    'qty' => $qty,
                    'um' => $contract->monetary_unit,
                    'unitPriceContract' => displayPrice($contract->item_price, $contract->currency->code),
                    'unitPriceLocal' => displayPrice($unitPrice),
                    'valueWithoutTaxInLocalCurrency' => displayPrice($valueWithoutTaxInLocalCurrency),
                    'valueWithoutTaxInContractCurrency' => displayPrice($valueWithoutTaxInContractCurrency, $contract->currency->code),
                    'vat' => $tax,
                    'totalTaxInLocalCurrency' => displayPrice($totalTaxInLocalCurrency),
                    'totalTaxInContractCurrency' => displayPrice($totalTaxInContractCurrency, $contract->currency->code),
                ],
            ],
        ];

        if ($params['defaultLanguage'] !== App::getLocale()) {
            return view('invoice-'.$params['defaultLanguage'], $params);
        }

        return view('invoice', $params);
    }

    private function getExchangeRate(Carbon $carbon, Currency $currency = null): float|int
    {
        $currencyDate = clone $carbon;

        if ($carbon->format('l') == 'Monday') {
            $currencyDate->subDays(3);
        } elseif ($carbon->format('l') == 'Sunday') {
            $currencyDate->subDays(2);
        } else {
            $currencyDate->subDay();
        }

        $currencyRate = CurrencyRate::query()
            ->where('currency_id', $currency->id)
            ->where('day', $currencyDate->toDateString())
            ->first();

        return $currencyRate->value / 10000;
    }
}
