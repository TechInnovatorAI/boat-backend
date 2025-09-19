<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CatalogModel extends Model
{
    protected $fillable = [
        'company_id',     // Company ID for the manufacturer
        'name',           // Name of the yacht model (e.g., "SuperSpeed 2000")
        'make_id',        // Make ID for the model
        'type_id',        // Type ID for the model
        'is_custom',      // Flag to mark if the model is custom or standard
        'created_by_user_id'
    ];

    public function yacht()
    {
        return $this->hasMany(Yacht::class);
    }

    public function items()
    {
        return $this->hasMany(CatalogItem::class, 'model_id');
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
    public function type()
    {
        return $this->belongsTo(SpcNodeType::class, 'spc_node_type_id');
    }

    public function catalogItem()
    {
        return $this->hasOne(SpcNodeType::class, 'model_id');
    }

    public function make()
    {
        return $this->belongsTo(CatalogMake::class, 'make_id');
    }
}
