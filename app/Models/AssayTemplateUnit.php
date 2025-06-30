<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssayTemplateUnit extends Model
{
    use HasFactory;

    protected $table = 'assay_template_units';

    public function unit()
    {
        return $this->belongsTo('App\Models\CatalogUom', 'unit_id');
    }
}
