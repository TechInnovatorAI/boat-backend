<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CatalogItem extends Model
{
    protected $fillable = [
        'name',           // Name of the yacht model (e.g., "SuperSpeed 2000")
        'make_id',        // Make ID for the model
        'model_id',        // Make ID for the model
        'spc_node_type_id',        // Type ID for the model
        'system_id',      // Flag to mark if the model is custom or standard
    ];

    /**
     * Get the yacht associated with the yacht model.
     */
    public function yacht()
    {
        return $this->hasMany(Yacht::class);
    }


    public function spcNodes()
    {
        return $this->hasMany(SpcNode::class);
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
        return $this->hasOne(SpcNodeType::class, 'model_id');
    }

    public function catalogMake()
    {
        return $this->belongsTo(CatalogMake::class, 'make_id');
    }
}
