<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Relationship extends Model
{
    protected $fillable = [
        'family_id',
        'parent_id',
        'child_id',
        'person1_id',
        'person2_id',
        'type',
        'married_date',
        'is_divorced'
    ];

    protected $casts = [
        'family_id' => 'integer',
        'parent_id' => 'integer',
        'child_id' => 'integer',
        'person1_id' => 'integer',
        'person2_id' => 'integer',
        'married_date' => 'date',
        'is_divorced'  => 'boolean',
    ];

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Person::class, 'parent_id');
    }
    public function child(): BelongsTo
    {
        return $this->belongsTo(Person::class, 'child_id');
    }
    public function person1(): BelongsTo
    {
        return $this->belongsTo(Person::class, 'person1_id');
    }
    public function person2(): BelongsTo
    {
        return $this->belongsTo(Person::class, 'person2_id');
    }
}
