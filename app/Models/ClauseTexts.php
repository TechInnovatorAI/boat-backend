<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClauseTexts extends Model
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
        return $this->belongsTo(Language::class);
    }

    public function regulationStructures()
    {
        return $this->belongsTo(RegulationStructure::class);
    }
}
