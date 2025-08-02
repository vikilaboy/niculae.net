<?php

namespace App\Services\Bnr;

class ExchangeRates
{
    /** @var DailyRates[] */
    private array $byDate = [];

    public function __construct(string $xmlContent)
    {
        $xml = simplexml_load_string($xmlContent);
        $namespaces = $xml->getNamespaces(true);
        $root = $xml->children($namespaces['']);
        $body = $root->Body->children($namespaces['']);

        foreach ($body->Cube as $cube) {
            $date = (string)$cube->attributes()->date;
            $daily = new DailyRates($date);

            foreach ($cube->Rate as $r) {
                $attr = $r->attributes();
                $currency = (string)$attr->currency;
                $mult = isset($attr->multiplier) ? (int)$attr->multiplier : 1;
                $rawValue = (float)$r;

                $daily->addRate(new Rate($currency, $rawValue, $mult));
            }

            $this->byDate[$date] = $daily;
        }
    }

    public function getDailyRates(string $date): ?DailyRates
    {
        return $this->byDate[$date] ?? null;
    }

    /** @return DailyRates[] */
    public function getAllDates(): array
    {
        krsort($this->byDate);

        return $this->byDate;
    }
}
