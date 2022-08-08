<?php

namespace App\Console\Commands;

use App\Models\Contract;
use App\Models\CurrencyRate;
use App\Models\Currency;
use Carbon\Carbon;
use Illuminate\Console\Command;

class Invoice extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'invoice:generate';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate invoice for a given contract';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $contractArgument = $this->ask('What is the contract id ?');

        $contract = Contract::query()->find($contractArgument);

        if (!$contract instanceof Contract) {
            $this->error(__('Contract :contract was not found', ['contract' => $contractArgument]));
            exit;
        }

        try {
            $submittedIssueDate = Carbon::parse($this->ask('What is the issue date ?',
                now()->subDay()->toDateString()));
        } catch (\Exception $exception) {
            $this->error($exception->getMessage());
            exit;
        }

        $qty = (int)$this->ask('Quantity ?', 168);

        $rate = 1;

        if ($contract->currency) {
            $rate = $this->getExchangeRate($submittedIssueDate, $contract->currency);
        }

        $unitPrice = $contract->item_price * $rate;
        $valueWithoutTaxInLocalCurrency = $qty * $unitPrice;
        $valueWithoutTaxInContractCurrency = $qty * $contract->item_price;
        $tax = $contract->tax->rate;
        $totalTaxInContractCurrency = $tax / 100 * $valueWithoutTaxInContractCurrency;
        $totalTaxInLocalCurrency = $tax / 100 * $valueWithoutTaxInLocalCurrency;

        $this->info(__('Generating invoice for customer :customer', ['customer' => $contract->customer->name]));
        $this->newLine();
        $this->table(['Rate', 'Qty', 'Unit price', 'Tax', 'Value wot VAT', 'Total VAT', 'Total'],
            [
                [
                    $rate,
                    $qty,
                    $this->displayPrice($unitPrice).' / '.$contract->item_price,
                    $tax,
                    $this->displayPrice($valueWithoutTaxInLocalCurrency).' / '.$this->displayPrice($valueWithoutTaxInContractCurrency,
                        $contract->currency),
                    $this->displayPrice($totalTaxInLocalCurrency).' / '.$this->displayPrice($totalTaxInContractCurrency,
                        $contract->currency),
                    $this->displayPrice($valueWithoutTaxInLocalCurrency + $totalTaxInLocalCurrency).' / '.$this->displayPrice($totalTaxInContractCurrency + $valueWithoutTaxInContractCurrency,
                        $contract->currency),
                ],
            ]);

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
            'id' => '000219',
            'batch' => 'VN',
            'date' => $submittedIssueDate->toDateString(),
            'supplier' => $contract->supplier,
            'customer' => $contract->customer,
            'print' => false,
            'totalTaxInLocalCurrency' => $this->displayPrice($totalTaxInLocalCurrency),
            'totalTaxInContractCurrency' => $this->displayPrice($totalTaxInContractCurrency, $contract->currency),
            'totalInLocalCurrency' => $this->displayPrice($valueWithoutTaxInLocalCurrency + $totalTaxInLocalCurrency),
            'totalInContractCurrency' => $this->displayPrice($totalTaxInContractCurrency + $valueWithoutTaxInContractCurrency,
                $contract->currency),
            'products' => [
                [
                    'name' => $contract->default_item_text,
                    'qty' => $qty,
                    'um' => $contract->monetary_unit,
                    'unitPriceContract' => $this->displayPrice($contract->item_price, $contract->currency),
                    'unitPriceLocal' => $this->displayPrice($unitPrice),
                    'valueWithoutTaxInLocalCurrency' => $this->displayPrice($valueWithoutTaxInLocalCurrency),
                    'valueWithoutTaxInContractCurrency' => $this->displayPrice($valueWithoutTaxInContractCurrency,
                        $contract->currency),
                    'vat' => $tax,
                    'totalTaxInLocalCurrency' => $this->displayPrice($totalTaxInLocalCurrency),
                    'totalTaxInContractCurrency' => $this->displayPrice($totalTaxInContractCurrency,
                        $contract->currency),
                ],
            ],
        ];

        view('invoice', $params)->render();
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

    private function displayPrice($price, Currency $currency = null): bool|string
    {
        return (new \NumberFormatter('ro_RO', \NumberFormatter::CURRENCY_ACCOUNTING))->formatCurrency($price,
            $currency ? $currency->code : 'RON');
    }
}
