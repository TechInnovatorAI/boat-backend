<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CatalogUom extends Model
{
    protected $fillable = [
        'name',
        'symbol',
        'uom_quantity_kind_id',
        'system_id',
        'to_base_factor',
        'description',
        'is_base',
        'approval_status',
        'approved_by'
    ];

    protected $casts = [

    ];

    protected $table = 'catalog_uoms';

    public function kind() {
        return $this->belongsTo(CatalogUomQuantityKind::class, 'uom_quantity_kind_id');
    }

    public function system()
    {
        return $this->belongsTo(CatalogUomSystem::class, 'system_id');
    }

    public function uomMeasures()
    {
        return $this->hasMany(CatalogMeasureUom::class, 'catalog_uom_id');
    }

    public function effects() {
        return $this->hasMany(EventEffect::class, 'value_uom_id');
    }



}
