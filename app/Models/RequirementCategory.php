<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RequirementCategory extends Model
{
    protected $fillable = [
        'name',
        'description'
    ];

    public function regulations()
    {
        return $this->hasMany(Regulation::class);
    }

}
