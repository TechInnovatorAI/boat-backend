<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventWork extends Model
{
    protected $fillable = [
        'event_id',
        'event_check_item_id',
        'action_id',
        'description',
        'planned',
        'started_at',
        'completed_at',
        'performed_by'
    ];

    protected $casts = [
        'planned' => 'boolean',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class, 'event_id');
    }

    public function action()
    {
        // adjust class if different (e.g., CatalogAction)
        return $this->belongsTo(CatalogAction::class, 'action_id');
    }

    public function performedBy()
    {
        return $this->belongsTo(User::class, 'performed_by');
    }

    public function eventCheckItem() {
        return $this->belongsTo(EventCheckItem::class, 'event_check_item_id');
    }
}
