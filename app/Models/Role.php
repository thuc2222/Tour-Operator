<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; // 🔥 QUAN TRỌNG: Phải có dòng này
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory;

    protected $fillable = ['name'];
}