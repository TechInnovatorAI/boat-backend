<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Measurement extends Model
{
    protected $fillable = [
        'measurable_type',
        'measurable_id',
        'catalog_measure_id',
        'value',
        'uom_id',
        'value_base',
        'measured_at',
        'source_event_id',
        'note'
    ];

    public function measurable() { return $this->morphTo(); }
    public function measure() { return $this->belongsTo(CatalogMeasure::class, 'catalog_measure_id'); }
    public function uom() { return $this->belongsTo(CatalogUom::class, 'uom_id'); }
    public function sourceEvent() { return $this->belongsTo(YachtEvent::class, 'source_event_id'); }
}