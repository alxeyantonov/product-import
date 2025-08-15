<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'code',
        'name',
        'description',
        'price',
        'stock',
        'discontinued_at',
    ];

    protected $casts = [
        'discontinued_at' => 'datetime',
    ];
}
