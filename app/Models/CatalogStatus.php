<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CatalogStatus extends Model
{
    protected $fillable = [
        'code',
        'name',
        'description',
        'category',
        'is_default',
        'is_terminal',
        'sort_order',
        'is_active'
    ];

    public function checkItems()
    {
        return $this->hasMany(EventCheckItem::class, 'result_status_id');
    }

}
