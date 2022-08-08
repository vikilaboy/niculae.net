<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    use HasFactory;

    public function displayInline(): string
    {
        return sprintf('%s, %s, %s %s, %s', $this->address, $this->zip_code, $this->state, $this->city, $this->country);
    }
}
