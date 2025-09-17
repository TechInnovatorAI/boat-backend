<?php

namespace App\Models;

use Database\Seeders\YachtEventCheckItemSeeder;
use Illuminate\Database\Eloquent\Model;

class YachtEvent extends Model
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

    public function checkItems() {
        return $this->hasMany(YachtEventCheckItem::class, 'event_id')->orderBy('sort_order');
    }

    public function works() {
        return $this->hasMany(YachtEventWork::class, 'event_id');
    }

    public function effects() {
        return $this->hasMany(YachtEventEffect::class, 'event_id');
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

}
