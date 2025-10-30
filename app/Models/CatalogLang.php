<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CatalogLang extends Model
{
    use HasFactory;

    protected $fillable = [
        'language_id',
        'text',
    ];

    public function language()
    {
        return $this->belongsTo(Language::class, 'language_id');
    }

    public function langable()
    {
        return $this->morphTo();
    }

}
