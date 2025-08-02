<?php

namespace App\Services\Bnr;

class DailyRates
{
    private array $rates = [];

    public function __construct(public string $date)
    {
    }

    public function addRate(Rate $rate): void
    {
        $this->rates[$rate->currency] = $rate;
    }

    /** @return Rate[] */
    public function getRates(): array
    {
        return $this->rates;
    }
}
