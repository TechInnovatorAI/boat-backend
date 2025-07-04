<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RequirementCategory extends Model
{
    protected $fillable = [
        'name',
        'description',
    ];

    public function sources()
    {
        return $this->hasMany(RequirementSource::class, 'requirement_category_id');
    }

    public function translations()
    {
        return $this->morphMany(CatalogLang::class, 'langable');
    }
}