<?php

namespace App\Services;


class Contract
{
    private string $defaultCurrency = 'EUR';

    private string $customerCountry;

    private int $itemPrice = 5000;

    private string $invoiceIssue = 'monthly'; //weekly, monthly, bi-monthly

    private string $itemsOnInvoice = 'month'; //hours, days, months, weeks, generic (1)

    private bool $autoIssueInvoice = true;

    private int $supplier;

    private int $customer;
}
