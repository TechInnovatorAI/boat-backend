<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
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

    public function checklists() {
        return $this->belongsToMany(
            Checklist::class,
            'checklist_checklist_items',
            'item_id',
            'checklist_id'
        );
    }

    public function targetable() {
        return $this->morphTo();
    }
}
