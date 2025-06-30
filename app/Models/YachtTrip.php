<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class YachtTrip extends Model
{
    protected $fillable = [
        'name',
        'start_date',
        'end_date',
        'yacht_crew_id',
        'yacht_id',
        'departure_port',
        'destination_port',
        'notes',
    ];

    public function yachtCrew(): BelongsTo
    {
        return $this->belongsTo(YachtCrew::class);
    }

    public function yacht(): BelongsTo
    {
        return $this->belongsTo(Yacht::class);
    }

}