<?php

namespace App\Models;

use Carbon\Carbon;
use Carbon\Traits\Timestamp;
use Illuminate\Database\Eloquent\Model;

/**
 * @property integer $id
 * @property integer $currency_id
 * @property integer $value
 * @property Carbon $day
 * @property Carbon $created_at
 * @property Carbon $updated_at
 */
class CurrencyRate extends Model
{
    use Timestamp;

    protected $fillable = ['currency_id', 'value', 'day'];

    protected array $dates = ['created_at', 'updated_at', 'day'];

    /**
     * @throws \Exception
     */
    public static function getExchangeRate(Carbon $carbon, Currency $currency = null): float|int
    {
        if ($currency->is_local) {
            return 1;
        }

        if ($carbon->isFuture()) {
            $carbon = now();
        }

        $currencyDate = clone $carbon;

        if ($carbon->format('l') == 'Monday') {
            $currencyDate->subDays(3);
        } elseif ($carbon->format('l') == 'Sunday') {
            $currencyDate->subDays(2);
        } else {
            $currencyDate->subDay();
        }

        /** @var CurrencyRate $currencyRate */
        $currencyRate = CurrencyRate::query()
            ->where('currency_id', $currency->id)
            ->where('day', $currencyDate->toDateString())
            ->first();

        $k = 0;
        while (!$currencyRate) {
            $currencyDate->subDay();

            // Skip weekends
            if ($currencyDate->format('l') == 'Sunday') {
                $currencyDate->subDays(2);
            } elseif ($currencyDate->format('l') == 'Saturday') {
                $currencyDate->subDay();
            }

            $currencyRate = CurrencyRate::query()
                ->where('currency_id', $currency->id)
                ->where('day', $currencyDate->toDateString())
                ->first();

            $k++;
            if ($k > 7) {
                throw new \Exception('Currency rate not found for currency ID ' . $currency->id);
            }
        }

        return $currencyRate->value / 10000;
    }
}
