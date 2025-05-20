<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RequirementCategory extends Model
{
    protected $fillable = [
        'name',
        'description',
        'model_type' //  used for "dynamic model instantiation"
    ];

    public function items()
    {
        return $this->hasMany($this->model_type, 'requirement_category_id');
    }

}
