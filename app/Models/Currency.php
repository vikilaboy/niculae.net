<?php

namespace App\Models;

use Carbon\Carbon;
use Carbon\Traits\Timestamp;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property integer $id
 * @property string $name
 * @property string $code
 * @property string $symbol
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property Carbon $deleted_at
 */
class Currency extends Model
{
    use SoftDeletes;
    use Timestamp;
    use HasFactory;

    public $timestamps = true;

    public $dates = ['created_at', 'updated_at', 'deleted_at'];

    protected $fillable = ['name', 'symbol', 'code'];
}
