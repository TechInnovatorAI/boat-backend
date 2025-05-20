<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Regulation extends Model
{
    protected $fillable = [
        'reference',
        'title',
        'regulator_id',
        'language_id',
        'country_id',
        'company_id',
        'version',
        'issue_date',
        'deprecate_date',
        'current',
        'url'
    ];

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

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function documentNodes()
    {
        return $this->morphMany(DocumentNode::class, 'documentable');
    }


    public function requirementCategory()
    {
        return $this->belongsTo(RequirementCategory::class);
    }

    public function requirements()
    {
        return $this->morphMany(Requirement::class, 'App/Regulation', 'requirementable');
    }
}
