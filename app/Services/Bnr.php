<?php

namespace App\Services;

use Carbon\Carbon;
use Exception;
use SimpleXMLElement;

class Bnr
{
    public string $xmlDocument = '';

    public string $date = '';

    public array $currency = [];

    /**
     * @throws Exception
     */
    public function __construct($url = null)
    {
        $this->xmlDocument = file_get_contents($url ?? config('app.currency.external_url'));
        $this->parseXMLDocument();
    }

    /**
     * @throws Exception
     */
    public function parseXMLDocument(): void
    {
        $xml = new SimpleXMLElement($this->xmlDocument);

        $this->date = $xml->Header->PublishingDate;

        foreach ($xml->Body->Cube->Rate as $line) {
            $this->currency[] = ['name' => $line['currency'], 'value' => $line, 'multiplier' => $line['multiplier']];
        }
    }

    public function getExchangeRate($currency)
    {
        foreach ($this->currency as $line) {
            if ($line['name'] == $currency) {
                return $line['value'];
            }
        }

        return 0;
    }

    /**
     * @throws Exception
     */
    public static function getExchangeRateHistory($currency = null): array
    {
        if (empty(config('app.currency.external_url'))) {
            throw new Exception(__('There is no link associated to the requested currency [:currency]',
                ['currency' => $currency]));
        }

        $xmlString = file_get_contents(config('app.currency.external_url'));
        $xml = simplexml_load_string($xmlString);
        $ns = $xml->getNamespaces(true);
        $root = $xml->children($ns['']);
        $body = $root->Body->children($ns['']);
        $cube = $body->Cube;
        $rates = [];

        foreach ($cube->Rate as $rate) {
            $attrs = $rate->attributes();
            $currency = (string)$attrs->currency;
            $multiplier = isset($attrs->multiplier) ? (int)$attrs->multiplier : 1;
            $value = (float)$rate;
            $effectiveRate = $value / $multiplier;

            $rates[$currency] = [
                'multiplier' => $multiplier,
                'raw' => $value,
                'rate' => $effectiveRate,
            ];
        }

        return $rates;
    }
}
