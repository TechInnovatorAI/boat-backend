<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CatalogUomSystem extends Model
{

    protected $fillable = [
        'code',
        'name',
        'description',
    ];

    protected $table = 'catalog_uom_systems'; // Tells Eloquent which table this model maps to. Not needed if Model follows laravel convention

    public function uoms() {
        return $this->hasMany(CatalogUom::class, 'system_id');
    }

}
