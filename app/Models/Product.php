<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $table = 'products';

    public function brand()
    {
        return $this->belongsTo('App\Models\Brand', 'brand_id');
    }

    public function product_category()
    {
        return $this->belongsTo('App\Models\ProductCategory', 'product_category_id');
    }

    public function documents()
    {
        return $this->belongsToMany(CatalogDocument::class, 'product_documents', 'product_id', 'document_id');
    }

    public function assayTemplates()
    {
        return $this->hasMany('App\Models\AssayTemplate', 'product_id')->with('assayItemTemplates', 'master', 'itemUnits');
    }

    public function productAffiliates()
    {
        return $this->hasMany('App\Models\ProductAffiliate', 'product_id')->with('affiliate');
    }
}
