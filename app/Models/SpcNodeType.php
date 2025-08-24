<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SpcNodeType extends Model
{
    protected $fillable = [
        'name',
        'description',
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

    public function spcNode()
    {
        return $this->belongsTo(SpcNode::class);
    }


    public function userSystemNode()
    {
        return $this->hasMany(YachtSystemNode::class);
    }

}
