<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TourDate extends Model
{
    protected $guarded = [];

    // 1. CAST DATE: Đảm bảo Laravel hiểu đây là ngày tháng
    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'sold_seats',
        'pending_seats',
    ];

    public function tourProgram(): BelongsTo
    {
        return $this->belongsTo(TourProgram::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    // 2. FIX LỖI HIỂN THỊ NGÀY (ACCESSOR)
    // Tạo một thuộc tính ảo để hiển thị trong Dropdown
    // Format cứng 'd/m/Y' tại Server (PHP) giúp tránh lỗi Timezone của Javascript
    public function getTourLabelAttribute(): string
    {
        $tourName = $this->tourProgram->name ?? 'Unknown Tour';
        $date = $this->start_date ? $this->start_date->format('d/m/Y') : 'N/A';
        
        return "{$tourName} ({$date})";
    }

    // --- CÁC HÀM TÍNH TOÁN CHỖ (INVENTORY) ---

    public function getSoldSeatsAttribute(): int
    {
        return $this->bookings()
            ->whereIn('status', ['confirmed', 'completed'])
            ->sum('number_of_guests');
    }

    public function getPendingSeatsAttribute(): int
    {
        return $this->bookings()
            ->where('status', 'pending')
            ->sum('number_of_guests');
    }

    public function getRemainingSeatsAttribute(): int
    {
        return $this->capacity - ($this->sold_seats + $this->pending_seats);
    }
}