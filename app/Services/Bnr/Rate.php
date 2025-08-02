<?php

namespace App\Services\Bnr;

class Rate
{
    public function __construct(public string $currency, public float $rawValue, public int $multiplier = 1)
    {
    }

    public function getValue(): float
    {
        return $this->rawValue / $this->multiplier;
    }

}
