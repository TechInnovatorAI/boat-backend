<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LanguageText extends Model {
  use HasFactory, SoftDeletes;

  protected $table = 'language_texts';

  protected $fillable = [
    'language_id',
    'text',
    'type',
    'parent_id',
    'model_id'
  ];

  public function language() {
    return $this->belongsTo('App\Models\Language', 'language_id');
  }
}
