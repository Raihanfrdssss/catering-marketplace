<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MerchantProfile extends Model
{
    protected $fillable = ['business_name', 'description', 'contact', 'address', 'latitude', 'longitude', 'minimum_portions'];
}
