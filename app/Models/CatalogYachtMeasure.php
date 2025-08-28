<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CatalogYachtMeasure extends Model
{
    protected $fillable = [
        'symbol',
        'name',
        'description',
        'base_uom',
        'decimal_places',
    ];

  /*  public function allowedUoms()
    {
        return $this->belongsTo(CatalogYachtMeasureUom::class, 'base_uom_id', 'id')->withDefault(['name' => '']);
    } */
    public function allowedUoms()
    {
        return $this->belongsToMany(CatalogUom::class,'catalog_yacht_measure_uoms', 'catalog_yacht_measure_id', 'catalog_uom_id');
    }
    public function yachtMeasureUom()
    {
        return $this->belongsTo(Uom::class, 'catalog_yacht_measure_uom');
    }

    /**
     * Get the type of object associated with the model.
     */
    public function catalogType()
    {
        return $this->belongsTo(CatalogType::class);
    }

    public function catalogItem()
    {
        return $this->hasOne(SpcNodeType::class, 'model_id');
    }

    public function catalogMake()
    {
        return $this->belongsTo(CatalogMake::class, 'make_id');
    }


}
