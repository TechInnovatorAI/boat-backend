<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SpecificationCategory extends Model
{
    protected $fillable = [
        'name',
        'description',
    ];

    public function sources()
    {
        return $this->hasMany(SpecificationSource::class, 'specification_category_id');
    }
}