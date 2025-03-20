<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RegulationStructure extends Model
{
    protected $fillable = ['level', 'level_name', 'regulation_id'];

    /** @use HasFactory<\Database\Factories\RegulationStructureFactory> */
    use HasFactory;

    public function regulation() {
        return $this->belongsTo(Regulation::class);
    }

    public function clauses() {
        return $this->hasMany(Clause::class);
    }
}