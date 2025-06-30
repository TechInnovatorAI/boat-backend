<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssayTemplate extends Model
{
    use HasFactory;

    protected $table = 'assay_templates';

    public function master()
    {
        return $this->belongsTo('App\Models\MasterAssay', 'master_assay_id');
    }

    public function unitConversionBaseData()
    {
        return $this->belongsTo('App\Models\CatalogUom', 'unit_conversion_base');
    }

    public function itemUnits()
    {
        return $this->belongsToMany(CatalogUom::class, 'assay_template_units', 'assay_template_id', 'unit_id');
    }

    public function assayItemTemplates()
    {
        return $this->hasMany('App\Models\AssayItemTemplate', 'assay_template_id')->with('description', 'unitValue')->orderBy('positionNo');
    }

    public function product()
    {
        return $this->belongsTo('App\Models\Product', 'product_id')->with('brand.company', 'product_category');
    }

    public function defaultUOM()
    {
        return $this->belongsTo('App\Models\CatalogUom', 'default_uom');
    }
}
