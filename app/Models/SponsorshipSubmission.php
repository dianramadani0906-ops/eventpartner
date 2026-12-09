<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class SponsorshipSubmission extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'reference_code',
        'event_id',
        'package_id',
        'sponsor_id',
        'company_name',
        'industry',
        'pic_name',
        'pic_title',
        'pic_email',
        'pic_phone',
        'proposed_amount',
        'cooperation_goals',
        'special_requests',
        'status',
        'review_notes',
        'reviewed_by',
        'reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'proposed_amount' => 'decimal:2',
            'reviewed_at' => 'datetime',
        ];
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(SponsorshipPackage::class, 'package_id');
    }

    public function sponsor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sponsor_id');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(SubmissionDocument::class, 'submission_id');
    }

    public function negotiation(): HasOne
    {
        return $this->hasOne(Negotiation::class, 'submission_id');
    }

    public function agreement(): HasOne
    {
        return $this->hasOne(Agreement::class, 'submission_id');
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'submitted' => 'Diajukan',
            'under_review' => 'Dalam Review',
            'negotiating' => 'Negosiasi',
            'accepted' => 'Diterima',
            'rejected' => 'Ditolak',
            'cancelled' => 'Dibatalkan',
            default => ucfirst($this->status),
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'submitted' => 'tertiary',
            'under_review' => 'warning',
            'negotiating' => 'primary',
            'accepted' => 'success',
            'rejected', 'cancelled' => 'secondary',
            default => 'muted',
        };
    }
}
