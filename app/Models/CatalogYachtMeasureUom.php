<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CatalogYachtMeasureUom extends Model
{
    protected $fillable = [
        'catalog_yacht_measure_id',
        'catalog_uom_id',
    ];

    public function yachtMeasure()
    {
        return $this->belongsTo(CatalogYachtMeasure::class);
    }

    public function uom()
    {
        return $this->belongsTo(CatalogUom::class);
    }

}
