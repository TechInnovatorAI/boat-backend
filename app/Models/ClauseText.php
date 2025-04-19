<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClauseText extends Model
{
    protected $fillable = [
        'text',
        'language_id',
        'clause_id'
    ];

    /** @use HasFactory<\Database\Factories\ClausesTextFactory> */
    use HasFactory;

    public function language()
    {
        return $this->belongsTo(Language::class, 'language_id');
    }

    public function clause()
    {
        return $this->belongsTo(Clause::class, 'clause_id');
    }

    public function regulationStructures()
    {
        return $this->belongsTo(RegulationStructure::class);
    }
}
