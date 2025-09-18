<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventCheckItem extends Model
{
    protected $fillable = [
        'event_id',
        'checklist_item_id',
        'targetable_type',
        'targetable_id',
        'label',
        'required',
        'result_status_id',
        'comment',
        'sort_order'
    ];

    protected $casts = [
        'required' => 'boolean',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class, 'event_id');
    }
    /** Template checklist item this was cloned from */
    public function checklistItem()
    {
        return $this->belongsTo(ChecklistItem::class);
    }

    /** Polymorphic target (YachtSystemNode, Yacht, Crew, etc.) */
    public function targetable()
    {
        return $this->morphTo();
    }
    public function resultStatus()
    {
        return $this->belongsTo(CatalogStatus::class, 'result_status_id');
    }

}
