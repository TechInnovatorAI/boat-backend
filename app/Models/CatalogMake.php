<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CatalogMake extends Model
{
    protected $fillable = [
        'company_id',     // Company ID for the manufacturer
        'name',     // Make
    ];

    /**
     * Get the company associated with the yacht model.
     */
    public function company()
    {
        return $this->belongsTo(CatalogCompany::class, 'company_id', 'id');
    }

    /**
     * Get the company associated with the yacht model.
     */
    public function models()
    {
        return $this->hasMany(CatalogModel::class, 'make_id');
    }
}

