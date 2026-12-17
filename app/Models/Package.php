<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Package extends Model
{
    protected $fillable = ['name', 'description', 'price_per_portion', 'active'];

    protected function casts(): array
    {
        return ['price_per_portion' => 'integer', 'active' => 'boolean', 'archived_at' => 'datetime'];
    }

    public function merchant(): BelongsTo
    {
        return $this->belongsTo(MerchantProfile::class, 'merchant_id');
    }
}
