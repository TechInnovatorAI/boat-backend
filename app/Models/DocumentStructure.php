<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DocumentStructure extends Model
{
    protected $fillable = [
        'name',
        'level',
    ];

    /** @use HasFactory<\Database\Factories\RegulationStructureFactory> */
    use HasFactory;

    public function regulation()
    {
        return $this->belongsTo(Regulation::class);
    }

}