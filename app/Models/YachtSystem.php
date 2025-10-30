<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class YachtSystem extends Model
{
    protected $fillable = [
        'yacht_id',
        'system_id',
    ];

    /**
     * System of the yacht
     */
    public function catalogSystem()
    {
        return $this->belongsTo(CatalogSystem::class, 'system_id');
    }

    public function yachtSystemItems()
    {
        return $this->hasMany(YachtSystemItem::class, 'id');
    }

}
