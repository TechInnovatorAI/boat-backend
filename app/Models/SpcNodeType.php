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

    public function catalogSystem()
    {
        return $this->belongsTo(CatalogSystem::class, 'system_id');
    }

    public function catalogItems()
    {
        return $this->hasMany(CatalogItem::class, 'spc_node_type_id');
    }

    public function userSystemNode()
    {
        return $this->hasMany(YachtSystemNode::class);
    }

}
