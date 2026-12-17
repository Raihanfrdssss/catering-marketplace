<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MerchantProfile extends Model
{
    public function packages(): HasMany
    {
        return $this->hasMany(Package::class, 'merchant_id');
    }

    protected $fillable = ['business_name', 'description', 'contact', 'address', 'latitude', 'longitude', 'minimum_portions'];
}
