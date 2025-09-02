<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CatalogUom extends Model
{

    protected $table = 'catalog_uoms';

    public function kind() {
        return $this->belongsTo(CatalogUomQuantityKind::class, 'uom_quantity_kind_id'); }

}
