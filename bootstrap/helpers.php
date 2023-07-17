<?php

if (!function_exists('displayPrice')) {
    function displayPrice($price, $currencyCode = null): bool|string
    {
        $numberFormatter = (new NumberFormatter('ro_RO', NumberFormatter::CURRENCY_ACCOUNTING));

        if ($currencyCode) {
            return $numberFormatter->formatCurrency($price / 100, $currencyCode);
        }

        return $numberFormatter->format($price / 100);
    }
}
