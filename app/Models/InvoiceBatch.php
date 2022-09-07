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
 * @property integer $company_id
 * @property integer $document_type
 * @property string $batch
 * @property string $starting_with
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property Carbon|null $deleted_at
 * @property-read Company $company
 */
class InvoiceBatch extends Model
{
    use HasFactory;
    use HasTimestamps;
    use SoftDeletes;

    public final const DOC_TYPE_INVOICE = 1;
    public final const DOC_TYPE_RECEIPT = 2;
    public final const DOC_TYPE_PROFORMA = 3;
    public final const DOC_TYPE_NOTICE = 4;

    public $timestamps = true;

    protected $dates = ['created_at', 'updated_at', 'deleted_at'];

    protected $fillable = ['company_id', 'batch', 'document_type', 'starting_with'];

    public function company(): HasOne
    {
        return $this->hasOne(Company::class, 'id', 'company_id');
    }
}
