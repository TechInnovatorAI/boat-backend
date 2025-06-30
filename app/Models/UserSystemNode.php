<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Represents a user system node within the application.
 * Defines relationships between various models, including user, yacht, catalog item, and others,
 * while supporting parent/child and sibling associations.
 */
class UserSystemNode extends Model
{
    protected $fillable = [
        'user_id',
        'yacht_id',
        'specification_domain_id',
        'parent_id',
        'catalog_item_id',
        'node',
    ];

    public function item()
    {
        return $this->belongsTo(CatalogItem::class, 'catalog_item_id', 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function yacht()
    {
        return $this->belongsTo(Yacht::class);
    }

    public function category()
    {
        return $this->belongsTo(SpecificationCategory::class, 'specification_category_id', 'id');
    }

    public function domain()
    {
        return $this->belongsTo(SpecificationDomain::class, 'specification_domain_id', 'id');
    }

    // create parent / child relationships in table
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
