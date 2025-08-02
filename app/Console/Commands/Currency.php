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
    public function handle(): void
    {
        $this->updateHistory();
    }

    /**
     * @throws Throwable
     */
    private function updateHistory(): void
    {
        $currencies = CurrencyModel::query()->where('auto_update', CurrencyModel::AUTO_UPDATE_YES)->get();

        $rates = Bnr::getExchangeRateHistory();
        $today = now()->toDateString();
        /** @var CurrencyModel $currency */
        foreach ($currencies as $currency) {
            foreach ($rates as $iso => $rate) {
                if ($currency->code === $iso) {
                    $currencyRate = CurrencyRate::query()->firstOrNew(['currency_id' => $currency->id, 'day' => $today], ['value' => $rate['rate'] * 10000]);
                    $currencyRate->saveOrFail();
                    $this->info(sprintf('Updated %s for %s with new value of %s', $currency->code, $today, $currencyRate->value / 10000));
                }
            }
        }
    }
}
