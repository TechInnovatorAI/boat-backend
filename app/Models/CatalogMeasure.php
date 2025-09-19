<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CatalogMeasure extends Model
{
    protected $fillable = [
        'symbol',
        'name',
        'description',
        'base_uom_id',
        'decimal_places',
    ];

    public function allowedUoms()
    {
        return $this->belongsToMany(
            CatalogUom::class,
            'catalog_measure_uoms',
            'catalog_measure_id',
            'catalog_uom_id'
        )->withTimestamps();
    }

    public function baseUom()
    {
        return $this->belongsTo(CatalogUom::class, 'base_uom_id');
    }

    public function modelAssignments()
    {
        return $this->hasMany(CatalogMeasureModel::class, 'catalog_measure_id');
    }
}