<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Event extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'organizer_id',
        'category_id',
        'title',
        'slug',
        'short_description',
        'description',
        'start_date',
        'end_date',
        'time_range',
        'location',
        'city',
        'expected_audience',
        'audience_stats',
        'objectives',
        'schedule',
        'poster',
        'proposal_deck',
        'status',
        'sponsorship_open',
        'is_featured',
        'views_count',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'audience_stats' => 'array',
            'objectives' => 'array',
            'schedule' => 'array',
            'sponsorship_open' => 'boolean',
            'is_featured' => 'boolean',
        ];
    }

    public function organizer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'organizer_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(EventCategory::class, 'category_id');
    }

    public function packages(): HasMany
    {
        return $this->hasMany(SponsorshipPackage::class)->orderBy('sort_order')->orderByDesc('amount');
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(SponsorshipSubmission::class);
    }

    public function agreements(): HasMany
    {
        return $this->hasMany(Agreement::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    public function getPosterUrlAttribute(): string
    {
        if ($this->poster && str_starts_with($this->poster, 'http')) {
            return $this->poster;
        }
        if ($this->poster) {
            return route('media.public', ['path' => ltrim($this->poster, '/')]);
        }

        return 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&w=1000&q=80';
    }

    public function getFormattedDateRangeAttribute(): string
    {
        if (! $this->end_date || $this->start_date->equalTo($this->end_date)) {
            return $this->start_date->translatedFormat('d M Y');
        }

        if ($this->start_date->month === $this->end_date->month && $this->start_date->year === $this->end_date->year) {
            return $this->start_date->format('d').' - '.$this->end_date->translatedFormat('d M Y');
        }

        return $this->start_date->translatedFormat('d M').' - '.$this->end_date->translatedFormat('d M Y');
    }
}
