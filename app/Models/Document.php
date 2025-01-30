<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Document extends Model {
  use HasFactory;

  protected $table = 'documents';

  protected $fillable = [
    'name',
  ];

  public function product_document() {
    return $this->belongsToMany(Product::class, 'product_documents', 'document_id', 'product_id');
  }
}
