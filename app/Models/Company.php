<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Company extends Model
{
    use HasTranslations;

    protected $fillable = [
        'name',
        'tagline',
        'image',
        'address',
        'phone',
        'email',
        'site_currency',  
        'currency_symbol',
        'exchange_rate', 
        'exchange_rates',
        'date_format', 
    ];

    public array $translatable = [
        'name',
        'tagline',
        'address',
    ];

    protected $casts = [
        'exchange_rates' => 'array',
    ];

    // ...
}