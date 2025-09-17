<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CatalogEventKind extends Model
{

    protected $fillable = [
        'code',
        'name',
        'description',
        'sort_order',

    ];

    public function events()
    {
        return $this->hasMany(YachtEvent::class, 'event_kind_id');
    }

}
