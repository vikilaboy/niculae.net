<?php

namespace App\Models;

use Carbon\Carbon;
use Carbon\Traits\Timestamp;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property-read int $id
 * @property int $currency_id
 * @property int $invoice_default_currency
 * @property int $supplier_id
 * @property int $customer_id
 * @property int|null $tax_id
 * @property int $item_price
 * @property string $number
 * @property string $monetary_unit
 * @property Carbon $valid_from
 * @property Carbon|null $valid_to
 * @property int $invoice_due_date
 * @property string|null default_item_text
 * @property int $issuing_period
 * @property int $auto_issue
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property Carbon $deleted_at
 * @property-read Company $supplier
 * @property-read Company $customer
 * @property-read Tax $tax
 * @property-read Currency $currency
 * @property-read Currency $invoiceDefaultCurrency
 */
class Contract extends Model
{
    use SoftDeletes;
    use Timestamp;
    use HasFactory;

    public const ISSUING_PERIOD_MONTHLY = 1;
    public const ISSUING_PERIOD_BI_MONTHLY = 2;

    public const AUTO_ISSUE_NO = 0;
    public const AUTO_ISSUE_YES = 1;

    public $timestamps = true;

    public $dates = ['created_at', 'updated_at', 'deleted_at'];

    public function supplier(): HasOne
    {
        return $this->hasOne(Company::class, 'id', 'supplier_id');
    }

    public function customer(): HasOne
    {
        return $this->hasOne(Company::class, 'id', 'customer_id');
    }

    public function currency(): HasOne
    {
        return $this->hasOne(Currency::class, 'id', 'currency_id');
    }

    public function tax(): HasOne
    {
        return $this->hasOne(Tax::class, 'id', 'tax_id');
    }

    public function invoiceDefaultCurrency(): HasOne
    {
        return $this->hasOne(Currency::class, 'id', 'invoice_default_currency');
    }

    public function defaultCurrencyDiffersFromLocal(): bool
    {
        return $this->invoiceDefaultCurrency->is_local === Currency::IS_LOCAL_NO;
    }
}
