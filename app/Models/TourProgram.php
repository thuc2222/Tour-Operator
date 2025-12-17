<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TourProgram extends Model
{
    use HasFactory;

    // Cho phép lưu tất cả các cột (bao gồm price, days, nights vừa thêm)
    protected $guarded = [];

    protected $fillable = [
    // ... các trường cũ
    'departure_mode',
    'operating_days',
    'min_advance_booking_days',
    'child_price_type',
    'child_price_value',
    'infant_price_type',
    'infant_price_value',
    ];
    protected $casts = [
    //    'included' => 'array',
    //    'excluded' => 'array',
        'images' => 'array',
        'transport' => 'array',
        'operating_days' => 'array',
        'destination' => 'array',
    ];

    /**
     * 🔥 QUAN TRỌNG: Đây là hàm fix lỗi "undefined method itineraries"
     * Trước đây tên là days(), giờ đổi thành itineraries() để tránh trùng cột 'days'
     */
    public function itineraries(): HasMany
    {
        // Nhớ thay 'TourDay' bằng tên Model quản lý ngày của bạn
        // ->orderBy('day_number') giúp sắp xếp đúng thứ tự Ngày 1, Ngày 2...
        return $this->hasMany(TourDay::class)->orderBy('day_number');
    }

    // Relationship với các ngày khởi hành (Tour Dates)
    public function tourDates(): HasMany
    {
        return $this->hasMany(TourDate::class);
    }
    
    // Relationship với bảng chiết tính (nếu có dùng tính năng Sync Price)
    public function estimations(): HasMany
    {
        return $this->hasMany(TourEstimation::class);
    }
}