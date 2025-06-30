<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class YachtSystemItem extends Model
{
    protected $fillable = [
        'yacht_system_id',
        'item_id',
    ];

    /**
     * System of the yacht
     */
    public function yachtSystem()
    {
        return $this->belongsTo(yachtSystem::class, 'yacht_system_id');
    }

    public function catalogItem()
    {
        return $this->belongsTo(CatalogItem::class, 'item_id');
    }

}
