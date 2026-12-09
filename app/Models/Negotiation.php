<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Negotiation extends Model
{
    use HasFactory;

    protected $fillable = [
        'submission_id',
        'status',
        'current_offer_amount',
        'agreed_terms_summary',
        'last_message_at',
    ];

    protected function casts(): array
    {
        return [
            'current_offer_amount' => 'decimal:2',
            'last_message_at' => 'datetime',
        ];
    }

    public function submission(): BelongsTo
    {
        return $this->belongsTo(SponsorshipSubmission::class, 'submission_id');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(NegotiationMessage::class)->orderBy('created_at');
    }
}
