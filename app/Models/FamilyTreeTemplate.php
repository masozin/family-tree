<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FamilyTreeTemplate extends Model
{
    protected $fillable = ['family_id', 'name', 'positions', 'is_default'];

    protected $casts = [
        'positions' => 'array',
        'is_default' => 'boolean',
    ];
}
