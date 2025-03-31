<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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
        return $this->belongsTo(Regulation::class);
    }

    public function clausesText()
    {
        return $this->hasMany(ClauseTexts::class, 'clause_id', 'id');

        return $this->belongsTo(Regulation::class);

    }
}


