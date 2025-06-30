<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssayItemTemplateUnit extends Model
{
    use HasFactory;

    protected $table = 'assay_item_template_units';

    public function unit_data()
    {
        return $this->belongsTo('App\Models\CatalogUom', 'unit_id');
    }
}
