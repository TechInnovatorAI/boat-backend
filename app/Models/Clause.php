<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use \Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Clause extends Model
{
    protected $fillable = [
        'clause_ref',
        'clause_text',
        'regulation_id',
        'regulation_structure_id'
    ];

    /** @use HasFactory<\Database\Factories\ClauseFactory> */
    use HasFactory;

    public function regulation()
    {
        return $this->belongsTo(Regulation::class, 'regulation_id', 'id');
    }

    public function clauseTexts(): HasMany
    {
        return $this->hasMany(ClauseText::class);
    }

    public function clauseText()
    {
        return $this->hasOne(ClauseText::class);
    }

    public function requirements(): MorphMany
    {
        return $this->morphMany(Requirement::class, 'requirementable');
    }
}


