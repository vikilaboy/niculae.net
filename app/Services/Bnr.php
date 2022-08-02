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
    public static function getExchangeRateHistory($currency): array
    {
        if (empty(config('app.currency.currency_rss_links')[$currency])) {
            throw new Exception(__('There is no link associated to the requested currency [:currency:]',
                ['currency' => $currency]));
        }

        $feed = file_get_contents(config('app.currency.currency_rss_links')[$currency]);
        $rss = simplexml_load_string($feed);

        $ret = [];

        /** @var SimpleXMLElement $element */
        foreach ($rss->channel->item as $element) {
            if (preg_match('/=(.*?)RON/', $element->title, $match) != 1) {
                continue;
            }

            $date = Carbon::parse($element->pubDate);

            $ret[$date->toDateString()] = trim($match[1]);
        }

        return $ret;
    }
}
