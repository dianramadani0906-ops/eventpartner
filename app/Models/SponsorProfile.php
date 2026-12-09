<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SponsorProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'company_name',
        'industry',
        'pic_name',
        'pic_title',
        'phone',
        'website',
        'city',
        'address',
        'description',
        'logo',
        'annual_budget_min',
        'annual_budget_max',
        'is_verified',
    ];

    protected function casts(): array
    {
        return [
            'annual_budget_min' => 'decimal:2',
            'annual_budget_max' => 'decimal:2',
            'is_verified' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
