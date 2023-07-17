<?php

namespace App\Services;

use App\Models\Company;
use App\Models\Contract;
use App\Models\CurrencyRate;
use App\Models\Invoice;
use App\Models\InvoiceBatch;
use App\Models\InvoiceLine;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Throwable;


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

    /**
     * @throws Throwable
     */
    public static function create(
        Contract $contract,
        Carbon $issueDate,
        Carbon $dueDate,
        InvoiceBatch $invoiceBatch,
        $lang,
        string $productName,
        string $invoiceNumber,
        int $qty = 168,
        $status = Invoice::STATUS_CREATED,
    ): Invoice
    {
        $rate = 1;

        if ($contract->currency) {
            $rate = CurrencyRate::getExchangeRate($issueDate, $contract->currency);
        }

        $unitPrice = $contract->item_price * $rate;
        $valueWithoutTaxInLocalCurrency = $qty * $unitPrice;
        $valueWithoutTaxInContractCurrency = $qty * $contract->item_price;
        $tax = $contract->tax?->rate;
        $totalTaxInContractCurrency = $tax / 100 * $valueWithoutTaxInContractCurrency;
        $totalTaxInLocalCurrency = $tax / 100 * $valueWithoutTaxInLocalCurrency;

        DB::beginTransaction();

        $invoice = new Invoice();
        $invoice->fill([
            'supplier_id' => $contract->supplier->id,
            'customer_id' => $contract->customer->id,
            'currency_id' => $contract->currency->id,
            'batch_id' => $invoiceBatch->id,
            'lang' => $lang,
            'status' => $status,
            'number' => $invoiceNumber,
            'issue_date' => $issueDate,
            'due_date' => $dueDate,
            'total' => ($totalTaxInContractCurrency + $valueWithoutTaxInContractCurrency) * 100,
            'total_items_tax_inc' => ($totalTaxInContractCurrency + $valueWithoutTaxInContractCurrency) * 100,
            'total_items_tax_exc' => ($valueWithoutTaxInContractCurrency) * 100,
            'total_tax_inc' => ($totalTaxInContractCurrency + $valueWithoutTaxInContractCurrency) * 100,
            'total_tax_exc' => ($valueWithoutTaxInContractCurrency) * 100,

        ]);

        $invoice->saveOrFail();

        $invoiceLine = new InvoiceLine();
        $invoiceLine->fill([
            'invoice_id' => $invoice->id,
            'tax_id' => $contract->tax?->id,
            'name' => $productName,
            'price_tax_inc' => $totalTaxInContractCurrency * 100,
            'price_tax_exc' => $valueWithoutTaxInContractCurrency * 100,
            'quantity' => $qty,
            'um' => $contract->monetary_unit,
        ]);

        $invoiceLine->saveOrFail();

        DB::commit();

        return $invoice;
    }
}
