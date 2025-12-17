<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'full_name', 'avatar', 'email', 'phone', 'address',
        'dob', 'gender', 'nationality',
        'identity_type', 'identity_number', 'identity_issue_date', 'identity_expiry_date', 'identity_image',
        'source', 'type', 'internal_notes'
    ];

    protected $casts = [
        'dob' => 'date',
        'identity_issue_date' => 'date',
        'identity_expiry_date' => 'date',
    ];

    // Quan hệ với Booking (Lịch sử đặt dịch vụ)
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}