<?php

namespace App\Console\Commands;

use App\Models\CurrencyRate;
use App\Services\Bnr;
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
    public function handle()
    {
        $this->updateHistory();

        //$curs = new Bnr();
        //$currencies = CurrencyModel::all();
        //
        ///** @var CurrencyModel $currency */
        //foreach ($currencies as $currency) {
        //    $currencyRate = CurrencyRate::firstOrNew(['currency_id' => $currency->id, 'day' => now()->toDateString()], ['value' => $curs->getExchangeRate($currency->code) * 10000]);
        //    $currencyRate->saveOrFail();
        //    $this->info(sprintf('Updated %s for %s with new value of %s', $currency->code, now()->toDateString(), $currencyRate->value / 10000));
        //}
    }

    /**
     * @throws Throwable
     */
    private function updateHistory()
    {
        $currencies = CurrencyModel::query()->where('auto_update', CurrencyModel::AUTO_UPDATE_YES)->get();

        /** @var CurrencyModel $currency */
        foreach ($currencies as $currency) {

            $rates = Bnr::getExchangeRateHistory($currency->code);
            foreach ($rates as $date => $rate) {
                $currencyRate = CurrencyRate::firstOrNew(['currency_id' => $currency->id, 'day' => $date], ['value' => $rate * 10000]);
                $currencyRate->saveOrFail();
                $this->info(sprintf('Updated %s for %s with new value of %s', $currency->code, $date, $currencyRate->value / 10000));
            }
        }
    }
}
