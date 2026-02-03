<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ClaimLink extends Model
{
    use HasFactory;

    protected $fillable = [
        'interview_id',
        'token_hash',
        'expires_at',
        'used_at',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'used_at'    => 'datetime',
    ];

    /* =========================
       Relationships
    ========================= */

    // Claim link belongs to one interview
    public function interview()
    {
        return $this->belongsTo(Interview::class);
    }

    /* =========================
       Helpers
    ========================= */

    // Check if link is expired
    public function isExpired(): bool
    {
        return $this->expires_at && now()->gt($this->expires_at);
    }

    // Check if link already used
    public function isUsed(): bool
    {
        return !is_null($this->used_at);
    }
}
