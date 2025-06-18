<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CatalogItem extends Model
{
    protected $fillable = [
        'name',
        'make_id',
        'model_id',
        'type_id',
        'system_id'
    ];

    public function catalogMake()
    {
        return $this->belongsTo(CatalogMake::class, 'make_id');
    }

    public function catalogModel()
    {
        return $this->belongsTo(CatalogModel::class, 'model_id');
    }

    public function catalogType()
    {
        return $this->belongsTo(CatalogType::class, 'type_id');
    }

    public function catalogSystem()
    {
        return $this->belongsTo(CatalogSystem::class, 'system_id');
    }

    public function userSystemNode()
    {
        return $this->hasMany(UserSystemNode::class);
    }

}
