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
 * @property integer $auto_update
 * @property bool $is_local
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property Carbon $deleted_at
 */
class Currency extends Model
{
    use SoftDeletes;
    use Timestamp;
    use HasFactory;

    public const AUTO_UPDATE_YES = 1;
    public const AUTO_UPDATE_NO = 0;

    public const IS_LOCAL_NO = false;
    public const IS_LOCAL_YES = true;

    public $timestamps = true;

    public $dates = ['created_at', 'updated_at', 'deleted_at'];

    public $casts = ['is_local' => 'bool'];

    protected $fillable = ['name', 'symbol', 'code', 'auto_update', 'is_local'];
}
