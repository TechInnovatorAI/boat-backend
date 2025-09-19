<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CatalogMakeScope extends Model
{

    protected $fillable = [
        'catalog_make_id',
        'scope_type',
        'scope_id',
    ];

    public function make()
    {
        return $this->belongsTo(CatalogMake::class, 'catalog_make_id');
    }

}
