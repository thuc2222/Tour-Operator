<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class City extends Model
{
    use HasFactory;

    // Model chỉ chứa logic dữ liệu
    protected $guarded = []; // Cho phép nhập tất cả dữ liệu

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }
}