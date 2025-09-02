<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CatalogUomQuantityKind extends Model
{
    protected $fillable = [
        'code',
        'name',
        'description',
    ];

  //  protected $table = 'catalog_uom_quantity_kinds';

    public function uoms()
    {
        return $this->hasMany(CatalogUom::class, 'uom_quantity_kind_id');
    }

}