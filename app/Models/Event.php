<?php

namespace App\Models;

use Database\Seeders\EventCheckItemSeeder;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
        'eventable_type',
        'eventable_id',
        'event_kind_id',
        'title',
        'status_id',
        'checklist_template_id',
        'created_by',
        'assigned_to',
        'notes',
        'started_at',
        'completed_at',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function eventable() {
        return $this->morphTo();
    } // YachtSystemNode, Yacht, etc.

    public function items() {
        return $this->hasMany(EventCheckItem::class, 'event_id')->orderBy('sort_order');
    }

    public function works() {
        return $this->hasMany(EventWork::class, 'event_id');
    }

    public function effects() {
        return $this->hasMany(EventEffect::class, 'event_id');
    }

    public function template() {
        return $this->belongsTo(CatalogChecklist::class, 'checklist_template_id');
    }

    public function status() {
        return $this->belongsTo(CatalogStatus::class, 'status_id');
    }

    public function yacht() {
        return $this->belongsTo(Yacht::class, 'yacht_id');
    }

    public function kind() {
        return $this->belongsTo(CatalogEventKind::class, 'event_kind_id');
    }
    // Users
    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

}
