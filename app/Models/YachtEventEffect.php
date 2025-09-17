<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class YachtEventEffect extends Model
{
    protected $fillable = [
        'event_id','catalog_measure_id','op','value','value_uom_id',
        'value_base','measured_before_base','measured_after_base','note'
    ];

    public function event() {
        return $this->belongsTo(YachtEvent::class);
    }
    public function measure() {
        return $this->belongsTo(CatalogMeasure::class, 'catalog_measure_id');
    }
    public function valueUom() {
        return $this->belongsTo(CatalogUom::class, 'value_uom_id');
    }
}
