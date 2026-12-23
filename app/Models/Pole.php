<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pole extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'city',
        'regions',
        'address',
        'phone',
        'email',
        'manager',
        'color',
        'map_x',
        'map_y',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'regions' => 'array',
            'map_x' => 'decimal:2',
            'map_y' => 'decimal:2',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }
}
