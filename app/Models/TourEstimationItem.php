<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TourEstimationItem extends Model
{
    use HasFactory;

    // Cho phép lưu tất cả các cột, bao gồm occupancy
    protected $guarded = [];

    // Quan hệ ngược về bảng cha
    public function estimation(): BelongsTo
    {
        return $this->belongsTo(TourEstimation::class);
    }
    
    // Quan hệ để lấy tên NCC
    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    // Quan hệ để lấy giá gốc dịch vụ
    public function supplierService(): BelongsTo
    {
        return $this->belongsTo(SupplierService::class);
    }
}