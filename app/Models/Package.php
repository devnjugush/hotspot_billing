<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'price_kes',
        'duration_minutes',
        'data_limit_mb',
        'is_featured',
        'is_active',
    ];
}
