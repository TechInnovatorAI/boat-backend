<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    use HasFactory;

    protected $table = 'companies';

    /**
     * Get the yacht models associated with the company.
     */
    public function yachtModels()
    {
        return $this->hasMany(YachtModel::class);
    }

    /**
     * Get the yachts associated with the company.
     */
    public function yachts()
    {
        return $this->hasMany(Yacht::class);
    }
}
