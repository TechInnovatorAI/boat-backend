<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CatalogChecklist extends Model
{
    protected $fillable = [
        'code',
        'name',
        'description',
        'sort_order',
    ];

    public function items()
    {
        return $this->belongsToMany(
            CatalogChecklistItem::class,
            'catalog_checklist_checklist_items',
            'checklist_id',
            'item_id'
        )
            ->withPivot('sort_order')
            ->withTimestamps()
            ->orderByPivot('sort_order')
            ->orderBy('catalog_checklist_items.id');
    }

}
