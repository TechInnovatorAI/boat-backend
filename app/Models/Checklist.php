<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Checklist extends Model
{
    protected $fillable = [
        'ownerable_type',
        'ownerable_id',
        'name',
        'description',
        'catalog_checklist_id',
        'is_active'
    ];

    public function ownerable() {
        return $this->morphTo();
    }

    public function items() {
        return $this->belongsToMany(
            ChecklistItem::class,
            'checklist_checklist_items', // pivot table
            'checklist_id',              // FK to checklist
            'item_id'                    // FK to checklist_item
        );
    }
}
