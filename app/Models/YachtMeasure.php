<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class YachtMeasure extends Model
{
    protected $fillable = [
        'yacht_id',
        'catalog_yacht_measure_id',
        'value_base',
        'input_value',
        'input_uom_id',
        'source',
        'measured_at',
        'value'
    ];

    public function yacht()
    {
        return $this->belongsTo(Yacht::class);
    }

    public function catalogMeasure()
    {
        return $this->belongsTo(CatalogYachtMeasure::class);
    }

    public function uom()
    {
        return $this->belongsTo(Uom::class, input_uom_id);
    }

    // 🎯 Accessor: Convert meters to feet (if metric)
    public function getValueInFeetAttribute(): ?float
    {
        if ($this->system === 'metric' && $this->uom === 'm') {
            return round($this->value * 3.28084, 2);
        }

        return null;
    }

    // Convert feet to meters if system is imperial
    public function getValueInMetersAttribute(): ?float
    {
        if ($this->system === 'imperial' && $this->uom === 'ft') {
            return round($this->value / 3.28084, 2);
        }

        return null;
    }
}
