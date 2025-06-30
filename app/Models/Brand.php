<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    use HasFactory;

    protected $table = 'brands';

    public function company()
    {
        return $this->belongsTo('App\Models\CatalogCompany', 'company_id');
    }
}
