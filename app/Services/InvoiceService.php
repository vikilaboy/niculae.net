<?php

namespace App\Services;

use App\Models\Company;
use App\Models\Invoice;
use App\Models\InvoiceBatch;

class InvoiceService
{
    public static function getNextNumber(Company $supplier, InvoiceBatch $invoiceBatch)
    {
        $lastInvoice = Invoice::query()
            ->where('supplier_id', $supplier->id)
            ->where('batch_id', $invoiceBatch->id)
            ->first()
            ->get();

        if ($lastInvoice instanceof Invoice) {
            return $lastInvoice->number + 1;
        }

        return $invoiceBatch->starting_with;
    }
}
