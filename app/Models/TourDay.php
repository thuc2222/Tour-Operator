<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TourDay extends Model
{
    use HasFactory;

    // --- QUAN TRỌNG: Dòng này cho phép lưu tất cả các cột (bao gồm day_number) ---
    protected $guarded = []; 

    public function tourProgram(): BelongsTo
    {
        return $this->belongsTo(TourProgram::class);
    }
}