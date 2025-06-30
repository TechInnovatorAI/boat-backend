<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CatalogEmail extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',           // Name of the company
    ];

    public function emailable()
    {
        return $this->morphTo();
    }

}
