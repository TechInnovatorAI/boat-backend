<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SpcNodeType extends Model
{
    protected $fillable = [
        'name',
        'description',
        'spg_group_id'
    ];

    public function catalogModel()
    {
        return $this->hasMany(CatalogModel::class);
    }

    public function catalogItems()
    {
        return $this->hasMany(CatalogItem::class, 'spc_node_type_id');
    }

    public function yachtSystemNode()
    {
        return $this->hasMany(YachtSystemNode::class);
    }

    // 1) Access the mapping rows (CatalogMeasureModel records)
    public function measureModels()
    {
        return $this->morphMany(CatalogMeasureModel::class, 'typable');
    }

    // 2) (Optional) Jump directly to the linked CatalogMeasure models
    public function catalogMeasures()
    {
        return $this->morphToMany(
            CatalogMeasure::class,          // related
            'typable',                      // morph name -> typable_type/_id
            'catalog_measure_models',       // pivot table
            'typable_id',                   // FK on pivot to this model
            'catalog_measure_id'            // FK on pivot to CatalogMeasure
        );
    }
}
