<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Person extends Model
{
    protected $table = 'persons';

    protected $fillable = [
        'family_id',
        'name',
        'gender',
        'birth_date',
        'birth_place',
        'death_date',
        'photo',
        'bio',
        'is_root'
    ];

    protected $casts = [
        'family_id'  => 'integer',
        'birth_date' => 'date',
        'death_date' => 'date',
        'is_root'    => 'boolean',
    ];

    public function family(): BelongsTo
    {
        return $this->belongsTo(Family::class);
    }

    // Semua relasi yang melibatkan person ini sebagai anak
    public function parentRelationships()
    {
        return Relationship::where('child_id', $this->id)
            ->where('type', 'parent_child')->get();
    }

    // Semua relasi pasangan
    public function spouseRelationships()
    {
        return Relationship::where(function ($q) {
            $q->where('person1_id', $this->id)
                ->orWhere('person2_id', $this->id);
        })->where('type', 'spouse')->get();
    }

    public function childRelationships()
    {
        return $this->hasMany(Relationship::class, 'child_id');
    }
}
