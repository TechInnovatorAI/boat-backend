<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CatalogMeasureModel extends Model
{
    protected $fillable = [
        'model_type',
        'catalog_measure_id',
        'default_display_uom_id',
    ];

    public function measure()
    {
        return $this->belongsTo(CatalogMeasure::class, 'catalog_measure_id');
    }

}
