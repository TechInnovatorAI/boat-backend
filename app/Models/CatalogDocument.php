<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CatalogDocument extends Model
{

    protected $fillable = [
        'title',
        'original_name',
        'mime_type',
        's3_path',
        'description',
    ];

    public function product_document()
    {
        return $this->belongsToMany(Product::class, 'product_documents', 'document_id', 'product_id');
    }

    public function documentable()
    {
        return $this->morphTo();
    }
}
