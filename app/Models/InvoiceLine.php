<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Concerns\HasTimestamps;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * @property integer $id
 * @property integer $invoice_id
 * @property integer $tax_id
 * @property string $name
 * @property string|null $reference
 * @property integer $price_tax_inc
 * @property integer $price_tax_exc
 * @property string $um
 * @property integer $quantity
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property Invoice $invoice
 * @property Tax $tax
 */
class InvoiceLine extends Model
{
    use HasTimestamps;

    public $timestamps = true;

    protected $fillable = [
        'invoice_id',
        'tax_id',
        'name',
        'reference',
        'price_tax_inc',
        'price_tax_exc',
        'quantity',
        'um',
    ];

    protected $dates = ['created_at', 'updated_at'];

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class, 'id', 'invoice_id');
    }

    public function tax(): HasOne
    {
        return $this->hasOne(Tax::class, 'id', 'tax_id');
    }
}
