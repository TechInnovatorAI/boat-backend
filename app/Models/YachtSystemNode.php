<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Represents a user system node within the application.
 * Defines relationships between various models, including user, yacht, catalog item, and others,
 * while supporting parent/child and sibling associations.
 */
class YachtSystemNode extends Model
{
    protected $fillable = [
        'yacht_id',
        'spc_node_id',
        'parent_id',
        'catalog_item_id',
        'source_spc_node_id',
        'origin',
        'linkage',
        'source_type',
        'source_id',
        'node',
    ];

    public function item()
    {
        return $this->belongsTo(SpcNodeType::class, 'catalog_item_id', 'id');
    }

    public function yacht()
    {
        return $this->belongsTo(Yacht::class);
    }

    public function specification()
    {
        return $this->belongsTo(SpcNode::class, 'specification_category_id', 'id');
    }

    public function children()
    {
        return $this->hasMany(self::class, 'parent_id');
    }

    public function parent()
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function siblings()
    {
        return $this->hasMany(self::class, 'parent_id')
            ->where('id', '!=', $this->id);
    }
}
