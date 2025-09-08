<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CatalogMake extends Model
{
    protected $fillable = [
        'company_id',     // Company ID for the manufacturer
        'name',     // Make
    ];

    public function company()
    {
        return $this->belongsTo(CatalogCompany::class, 'catalog_company_id', 'id');
    }

    public function items()
    {
        return $this->hasMany(CatalogItem::class, 'make_id');
    }
}

