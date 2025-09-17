<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CatalogMeasureModel extends Model
{
    protected $fillable = [
        'typable_type',
        'typable_id',
        'catalog_measure_id',
    ];

    // polymorph to the object being measured (Yacht, YachtSystemNode, etc.)
    public function typable()
    {
        return $this->morphTo();
    }
    public function measure()
    {
        return $this->belongsTo(CatalogMeasure::class, 'catalog_measure_id');
    }

}
