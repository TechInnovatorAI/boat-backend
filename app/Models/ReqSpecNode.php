<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReqSpecNode extends Model
{
    protected $fillable = [
        'req_spec_item_id',
        'parent_id',
        'node',
        'sort_order',
    ];

    /** @use HasFactory<\Database\Factories\RegulationFactory> */
    use HasFactory;

    public function language()
    {
        $this->belongsTo(Language::class);
    }

    public function item()
    {
        return $this->belongsTo(ReqSpecGroup::class);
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
        return $this->belongsTo(ReqSpecGroup::class, 'requirement_category_id', 'id');
    }

    public function requirements()
    {
        return $this->morphMany(UserRequirement::class, 'App/Regulation', 'requirementable');
    }
}
