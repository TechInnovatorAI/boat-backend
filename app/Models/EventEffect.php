<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventEffect extends Model
{
    protected $fillable = [
        'event_id',
        'event_check_item_id',
        'catalog_measure_id',
        'op',
        'value',
        'value_uom_id',
        'value_base',
        'measured_before_base',
        'measured_after_base',
        'note'
    ];

    protected $casts = [
        'value' => 'decimal:6',
        'value_base' => 'decimal:12',
        'measured_before_base' => 'decimal:12',
        'measured_after_base' => 'decimal:12',
    ];

    public function event() {
        return $this->belongsTo(Event::class, 'event_id');
    }
    public function measure() {
        return $this->belongsTo(CatalogMeasure::class, 'catalog_measure_id');
    }

    public function valueUom() {
        return $this->belongsTo(CatalogUom::class, 'value_uom_id');
    }

    public function eventCheckItem()
    {
        return $this->belongsTo(EventCheckItem::class, 'event_check_item_id');
    }
}
