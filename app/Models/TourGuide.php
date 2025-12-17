<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class TourGuide extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'code', 'phone', 'email',
        'languages', 'skills',
        'license_expiry_date', 'avatar',
        'daily_rate', 'currency', 'is_active'
    ];

    protected $casts = [
        'languages' => 'array',
        'skills' => 'array',
        'license_expiry_date' => 'date',
        'is_active' => 'boolean',
        'daily_rate' => 'decimal:2',
    ];

    // Quan hệ: Một HDV đi nhiều Tour (TourDate)
    public function tourDates(): BelongsToMany
    {
        return $this->belongsToMany(TourDate::class, 'tour_guide_assignment');
    }
}