<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CatalogModel extends Model
{
    protected $fillable = [
        'company_id',     // Company ID for the manufacturer
        'name',           // Name of the yacht model (e.g., "SuperSpeed 2000")
        'catalog_make_id',        // Make ID for the model
        'catalog_type_id',        // Type ID for the model
        'is_custom',      // Flag to mark if the model is custom or standard
    ];

    /**
     * Get the yacht associated with the yacht model.
     */
    public function yacht()
    {
        return $this->hasMany(Yacht::class);
    }

    /**
     * Get the company associated with the yacht model.
     */
    public function company()
    {
        return $this->belongsTo(CatalogCompany::class);
    }

    /**
     * Get the type of object associated with the model.
     */
    public function catalogType()
    {
        return $this->belongsTo(CatalogType::class);
    }

    public function catalogItem()
    {
        return $this->hasOne(CatalogItem::class, 'model_id');
    }

    public function catalogMake()
    {
        return $this->belongsTo(CatalogMake::class, 'make_id');
    }
}
