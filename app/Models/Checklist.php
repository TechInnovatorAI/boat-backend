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

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function ownerable() {
        return $this->morphTo();
    }

    /*
    public function works() {
        return $this->hasMany( EventWork::class, 'checklist_id');
    }
    */

    public function items()
    {
        return $this->belongsToMany(
            ChecklistItem::class,
            'checklist_checklist_items',
            'checklist_id',
            'item_id'
            )
            ->withPivot('sort_order')
            ->withTimestamps()
            ->orderByPivot('sort_order')
            ->orderBy('checklist_items.id');
    }

}
