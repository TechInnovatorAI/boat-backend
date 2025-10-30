<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChecklistItem extends Model
{
    protected $fillable = [
        'code',
        'label',
        'description',
        'required',
        'targetable_type',
        'targetable_id',
    ];

    protected $casts = [
        'required' => 'boolean',
    ];

    public function checklists()
    {
        return $this->belongsToMany(
            Checklist::class,
            'checklist_checklist_items',
            'item_id',
            'checklist_id'
        )
            ->withPivot('sort_order')
            ->withTimestamps();
    }

    /** Polymorphic target (YachtSystemNode, Yacht, Crew, etc.) */
    public function targetable()
    {
        return $this->morphTo();
    }

    /** Instantiated event check items cloned from this template */
    public function eventCheckItems()
    {
        return $this->hasMany(EventCheckItem::class, 'checklist_item_id');
    }
}
