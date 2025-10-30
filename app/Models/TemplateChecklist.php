<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TemplateChecklist extends Model
{
    protected $fillable = [
        'owner_type',
        'owner_id',
        'name',
        'description',
        'source_catalog_template_id',
        'is_active',
        'locale'
    ];

}
