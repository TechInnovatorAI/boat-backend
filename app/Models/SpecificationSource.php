<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SpecificationSource extends Model
{
    protected $fillable = [
        'specification_category_id',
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
        return $this->belongsTo(SpecificationCategory::class, 'specification_category_id', 'id');
    }

    public function domains()
    {
        return $this->hasMany(SpecificationDomain::class, 'specification_source_id', 'id');
    }
}
