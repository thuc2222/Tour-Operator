<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Supplier extends Model
{
    use HasFactory;

    protected $fillable = [
        'type', 'name', 'code', 'tax_code',
        'contact_person', 'phone', 'email', 'address', 'city_id',
        'bank_name', 'bank_account_number', 'bank_account_holder',
        'rating', 'status', 'metadata', 'note'
    ];

    protected $casts = [
        'metadata' => 'array', // Tự động chuyển JSON sang mảng
    ];

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }
    public function services(): HasMany
    {
        return $this->hasMany(SupplierService::class);
    }

}