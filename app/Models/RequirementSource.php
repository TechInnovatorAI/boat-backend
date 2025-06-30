<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RequirementSource extends Model
{
    protected $fillable = [
        'requirement_category_id',
        'reference',
        'title',
        'company_id',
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

    public function nodes()
    {
        return $this->hasMany(RequirementTextNode::class);
    }

    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function company()
    {
        return $this->belongsTo(CatalogCompany::class);
    }

    public function category()
    {
        return $this->belongsTo(RequirementCategory::class, 'requirement_category_id', 'id');
    }

    public function requirements()
    {
        return $this->morphMany(UserRequirement::class, 'App/Regulation', 'requirementable');
    }
}
