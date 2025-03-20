<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Regulation extends Model
{
    protected $fillable = ['reference', 'title', 'regulator', 'language_id', 'country_id', 'version', 'issue_date',
        'deprecate_date', 'current', 'url'];

    /** @use HasFactory<\Database\Factories\RegulationFactory> */
    use HasFactory;

    public function language()
    {
        $this->belongsTo(Language::class);
    }

    public function clauses()
    {
        return $this->hasMany(Clause::class);
    }

    public function regulationStructures()
    {
        return $this->hasMany(RegulationStructure::class);
    }

    public function country()
    {
        return $this->belongsTo(Country::class);
    }
}
