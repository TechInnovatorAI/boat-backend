<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CatalogChecklist extends Model
{
    protected $fillable = [
        'code',
        'name',
        'description',
        'sort_order',

    ];

}
