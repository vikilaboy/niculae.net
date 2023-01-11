<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Concerns\HasTimestamps;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property integer $id
 * @property integer $address_id
 * @property string $name
 * @property string $market_name
 * @property string|null $code
 * @property string|null $vat_id
 * @property string|null $registration
 * @property array|null $bank_accounts
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property Carbon $deleted_at
 * @property-read Address $address
 */
class Company extends Model
{
    use SoftDeletes;
    use HasTimestamps;
    use HasFactory;

    public $timestamps = true;

    protected $fillable = ['address_id', 'name', 'market_name', 'code', 'vat_id', 'registration', 'bank_accounts'];

    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $casts = [
        'bank_accounts' => 'array',
    ];

    public function address(): HasOne
    {
        return $this->hasOne(Address::class, 'id', 'address_id');
    }
}
