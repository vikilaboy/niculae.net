<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;

    public const TYPE_PROFORMA = 0;
    public const TYPE_INVOICE = 1;

    public const INTERNAL_NO = 0;
    public const INTERNAL_YES = 1;

    public const STATUS_CREATED = 0;
    public const STATUS_PAID = 1;
    public const STATUS_PARTIALLY_PAID = 2;
    public const STATUS_CANCELED = 3;
}
