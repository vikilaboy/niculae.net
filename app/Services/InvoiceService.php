<?php

namespace App\Services;

use App\Models\Company;
use App\Models\Contract;
use App\Models\Invoice;
use App\Models\InvoiceBatch;
use Carbon\Carbon;

class InvoiceService
{
    public static function getNextNumber(Company $supplier, InvoiceBatch $invoiceBatch): string
    {
        $lastNr = $invoiceBatch->starting_with;

        $lastInvoice = Invoice::query()
            ->select(['number'])
            ->where('supplier_id', $supplier->id)
            ->where('batch_id', $invoiceBatch->id)
            ->orderBy('number', 'desc')
            ->first();

        if ($lastInvoice instanceof Invoice) {
            $lastNr = $lastInvoice->number;
        }

        return str_pad($lastNr + 1, strlen($invoiceBatch->starting_with), '0', STR_PAD_LEFT);
    }

    public static function getLastIssuedInvoice(Contract $contract): ?Invoice
    {
        /** @var Invoice $invoice */
        $invoice = Invoice::query()
            ->select('invoices.*')
            ->join('contracts', 'invoices.customer_id', '=', 'contracts.customer_id')
            ->where('contracts.id', $contract->id)
            ->orderByDesc('invoices.id')
            ->first();

        return $invoice;
    }

}
