<?php

namespace App\Services;

use Exception;
use SimpleXMLElement;

class Bnr
{
    public string $xmlDocument = "";

    public string $date = "";

    public array $currency = [];

    /**
     * @throws Exception
     */
    public function __construct($url)
    {
        $this->xmlDocument = file_get_contents($url);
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
            $this->currency[] = ["name" => $line["currency"], "value" => $line, "multiplier" => $line["multiplier"]];
        }
    }

    public function getExchangeRate($currency)
    {
        foreach ($this->currency as $line) {
            if ($line["name"] == $currency) {
                return $line["value"];
            }
        }

        return 0;
    }
}
