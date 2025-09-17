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

    public function scopes()  // or rename to makeScopes() if you prefer
    {
        return $this->hasMany(CatalogMakeScope::class, 'catalog_make_id');
    }
    public function scopeAllowedFor($q, string $type, $id = null)
    {
        return $q->whereHas('scopes', function ($w) use ($type, $id) {
            $w->where('scope_type', $type);
            is_null($id) ? $w->whereNull('scope_id') : $w->where('scope_id', $id);
        });
    }

}

