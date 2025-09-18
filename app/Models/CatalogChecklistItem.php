<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CatalogChecklistItem extends Model
{
    protected $fillable = [
        'template_id',
        'spc_node_type_id',
        'label',
        'required',
        'sort_order',
    ];

    public function checklists()
    {
        return $this->belongsToMany(
            CatalogChecklist::class,
            'catalog_checklist_checklist_items',
            'item_id',
            'checklist_id'
            )
            ->withPivot('sort_order')
            ->withTimestamps();
    }

}