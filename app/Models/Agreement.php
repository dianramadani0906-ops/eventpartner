<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Agreement extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'agreement_number',
        'submission_id',
        'event_id',
        'package_id',
        'organizer_id',
        'sponsor_id',
        'agreed_amount',
        'agreement_date',
        'deliverables',
        'payment_terms',
        'cancellation_terms',
        'additional_notes',
        'status',
        'organizer_signatory_name',
        'organizer_signatory_title',
        'organizer_signature_data',
        'organizer_signed_at',
        'sponsor_signatory_name',
        'sponsor_signatory_title',
        'sponsor_signature_data',
        'sponsor_signed_at',
        'revision_notes',
    ];

    protected function casts(): array
    {
        return [
            'agreed_amount' => 'decimal:2',
            'agreement_date' => 'date',
            'deliverables' => 'array',
            'organizer_signed_at' => 'datetime',
            'sponsor_signed_at' => 'datetime',
        ];
    }

    public function submission(): BelongsTo
    {
        return $this->belongsTo(SponsorshipSubmission::class, 'submission_id');
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(SponsorshipPackage::class, 'package_id');
    }

    public function organizer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'organizer_id');
    }

    public function sponsor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sponsor_id');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(AgreementDocument::class);
    }

    public function realizations(): HasMany
    {
        return $this->hasMany(SponsorshipRealization::class);
    }

    public function getOverallProgressAttribute(): int
    {
        if ($this->realizations->isEmpty()) {
            return 0;
        }

        return (int) round($this->realizations->avg('progress_percentage'));
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'draft' => 'Draft Dibuat',
            'sent_to_sponsor' => 'Menunggu Tanda Tangan',
            'revision_requested' => 'Revisi Diminta',
            'signed', 'active' => 'Disepakati & Aktif',
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan',
            default => ucfirst($this->status),
        };
    }
}
