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

    public function catalogModel()
    {
        return $this->hasMany(CatalogModel::class);
    }

    public function catalogSystem()
    {
        return $this->hasMany(CatalogSystem::class, 'system_id');
    }

    public function catalogItems()
    {
        return $this->hasMany(CatalogItem::class, 'spc_node_type_id');
    }

    public function yachtSystemNode()
    {
        return $this->hasMany(YachtSystemNode::class);
    }

}
