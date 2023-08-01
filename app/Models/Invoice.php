<?php

namespace App\Models;

use Carbon\Carbon;
use Carbon\Traits\Timestamp;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property integer $id
 * @property integer $supplier_id
 * @property integer $customer_id
 * @property integer $currency_id
 * @property integer $batch_id
 * @property integer $type
 * @property string $lang
 * @property string $number
 * @property Carbon $issue_date
 * @property Carbon $due_date
 * @property integer $total
 * @property integer $total_items_tax_inc
 * @property integer $total_items_tax_exc
 * @property integer $total_tax_inc
 * @property integer $total_tax_exc
 * @property integer $status
 * @property string|null $note
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property Company $supplier
 * @property Company $customer
 * @property Currency $currency
 * @property InvoiceBatch $batch
 * @property Collection<InvoiceLine> $invoice_lines
 */
class Invoice extends Model
{
    use SoftDeletes;
    use Timestamp;

    public const TYPE_PROFORMA = 0;
    public const TYPE_INVOICE = 1;

    public const INTERNAL_NO = 0;
    public const INTERNAL_YES = 1;

    public const STATUS_CREATED = 0;
    public const STATUS_PAID = 1;
    public const STATUS_PARTIALLY_PAID = 2;
    public const STATUS_CANCELED = 3;

    public $timestamps = true;

    public array $dates = ['created_at', 'updated_at', 'deleted_at', 'issue_date', 'due_date'];

    public $attributes = [
        'type' => self::TYPE_INVOICE,
        'status' => self::STATUS_CREATED
    ];

    protected $casts = [
        'issue_date' => 'date',
        'due_date' => 'date'
    ];

    protected $fillable = [
        'supplier_id',
        'customer_id',
        'currency_id',
        'batch_id',
        'type',
        'lang',
        'number',
        'issue_date',
        'due_date',
        'total',
        'total_items_tax_inc',
        'total_items_tax_exc',
        'total_tax_inc',
        'total_tax_exc',
        'status',
        'note',
    ];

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

    public function batch(): HasOne
    {
        return $this->hasOne(InvoiceBatch::class, 'id', 'batch_id');
    }

    public function invoice_lines(): HasMany
    {
        return $this->hasMany(InvoiceLine::class, 'invoice_id', 'id');
    }
}
