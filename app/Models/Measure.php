<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Measure extends Model
{
    protected $fillable = [
        'sourceable_type',
        'sourceable_id',
        'catalog_measure_id',
        'value_base',
        'input_value',
        'input_uom_id'
    ];
    public function sourceable()
        {
            return $this->morphTo();
        }
    public function catalogMeasure()
        {
            return $this->belongsTo(CatalogMeasure::class);
        }
    public function inputUom()
        {
            return $this->belongsTo(CatalogUom::class, 'input_uom_id');
        }

    public function getbaseUomAttribute()
    {
        return $this->catalogMeasure?->baseUom;
    }
    public function getBaseUomSymbolAttribute()
    {
        return $this->catalogMeasure?->baseUom?->symbol;
    }
}
