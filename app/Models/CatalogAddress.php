<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CatalogAddress extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',           // Name of the company
    ];

    /**
     * Get the yacht models associated with the company.
     */
    public function companies()
    {
        return $this->belongsTo(CatalogCompany::class);
    }

    /**
     * Get the yachts associated with the company.
     */
    public function yachts()
    {
        return $this->hasMany(Yacht::class);
    }
}
