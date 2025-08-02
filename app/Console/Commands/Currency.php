<?php

namespace App\Console\Commands;

use App\Models\CurrencyRate;
use App\Services\Bnr\ExchangeRates;
use Illuminate\Console\Command;
use App\Models\Currency as CurrencyModel;
use Throwable;

class Currency extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'currency:update-rates';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Daily update the currency from BNR website';

    /**
     * @throws Throwable
     */
    public function handle(): void
    {
        $this->updateHistory();
    }

    /**
     * @throws Throwable
     */
    private function updateHistory(): void
    {
        try {
            $xmlContent = file_get_contents(config('app.currency.10_days_external_url'));
            $exchangeRates = new ExchangeRates($xmlContent);
        } catch (Throwable $e) {
            $this->error('Failed to fetch exchange rates: ' . $e->getMessage());
            return;
        }

        $rates = $exchangeRates->getAllDates();

        if (empty($rates)) {
            $this->error('No exchange rates found.');
            return;
        }

        $currencies = CurrencyModel::query()->where('auto_update', CurrencyModel::AUTO_UPDATE_YES)->get();

        foreach ($currencies as $currency) {
            foreach ($rates as $dailyRates) {
                $dailyRate = $dailyRates->date;
                foreach ($dailyRates->getRates() as $rate) {
                    if ($currency->code === $rate->currency) {
                        $currencyRate = CurrencyRate::query()->firstOrNew(['currency_id' => $currency->id, 'day' => $dailyRate], ['value' => $rate->rawValue * 10000]);
                        $currencyRate->saveOrFail();
                    }
                }
            }
        }
    }
}
