<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo; // Quan trọng: Import đúng thư viện Relation
use Illuminate\Database\Eloquent\Relations\HasMany;

class TourEstimation extends Model
{
    use HasFactory;

    protected $guarded = [];

    // Quan hệ 1-nhiều: Một bảng dự toán có nhiều dòng chi tiết
    public function items(): HasMany
    {
        // Đã sửa lỗi thừa ".php" ở đây
        return $this->hasMany(TourEstimationItem::class); 
    }

    // Quan hệ: Dự toán này thuộc về Tour Program nào
    public function tourProgram(): BelongsTo
    {
        return $this->belongsTo(TourProgram::class);
    }
}