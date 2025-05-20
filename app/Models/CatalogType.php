<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CatalogType extends Model
{
    protected $fillable = [
        'name',
        'description'
    ];

    public function catalogModel()
    {
        return $this->hasMany(CatalogModel::class);
    }

}
