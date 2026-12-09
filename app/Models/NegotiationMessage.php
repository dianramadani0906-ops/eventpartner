<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NegotiationMessage extends Model
{
    use HasFactory;

    protected $fillable = [
        'negotiation_id',
        'sender_id',
        'message_type',
        'body',
        'offer_amount',
        'attachment_path',
        'attachment_name',
        'attachment_size',
        'is_read',
    ];

    protected function casts(): array
    {
        return [
            'offer_amount' => 'decimal:2',
            'is_read' => 'boolean',
        ];
    }

    public function negotiation(): BelongsTo
    {
        return $this->belongsTo(Negotiation::class);
    }

    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_id');
    }
}
