<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Location extends Model
{
    use HasFactory;

    // Cho phép lưu tất cả các cột
    protected $guarded = [];

    /**
     * Quan hệ 1: Những Tour khởi hành từ địa điểm này
     * (VD: Lấy danh sách Tour khởi hành từ Hà Nội)
     */
    public function departingTours(): HasMany
    {
        return $this->hasMany(TourProgram::class, 'departure_city_id');
    }

    /**
     * Quan hệ 2: Những Tour có đi qua địa điểm này
     * (VD: Lấy danh sách Tour có ghé thăm Hội An)
     */
    public function visitingTours(): BelongsToMany
    {
        return $this->belongsToMany(TourProgram::class, 'tour_program_location');
    }
}