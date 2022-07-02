<?php

namespace App\Console\Commands;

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
    protected $signature = 'currency:update';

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
        $curs = new Bnr(config('app.currency.external_url'));
        $currencies = config('app.currency.external_currencies');

        foreach ($currencies as $item) {
            $currency = new CurrencyModel();
            $currency->name = $item;
            $currency->value = $curs->getExchangeRate($item) * 10000;
            $currency->saveOrFail();

            $this->info(sprintf('Updated %s with new value of %s', $item, $currency->value / 10000));
        }
    }
}
