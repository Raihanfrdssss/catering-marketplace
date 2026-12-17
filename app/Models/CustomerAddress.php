<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerAddress extends Model
{
    protected $fillable = ['label', 'full_address', 'latitude', 'longitude', 'is_default'];
}
