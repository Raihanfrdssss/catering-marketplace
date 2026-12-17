<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BusinessVerification extends Model
{
    protected $fillable = ['user_id', 'submitted_data', 'status', 'reviewer_id', 'decision_reason', 'decided_at', 'document_path'];

    protected function casts(): array
    {
        return ['submitted_data' => 'array', 'decided_at' => 'datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
