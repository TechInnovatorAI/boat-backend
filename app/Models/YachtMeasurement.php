<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class YachtMeasurement extends Model
{
    protected $fillable = [
        'yacht_id',
        'measure_type',
        'system',
        'value',
        'uom',
    ];

    public function yacht()
    {
        return $this->belongsTo(Yacht::class);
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
