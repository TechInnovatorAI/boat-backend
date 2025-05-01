<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class YachtMake extends Model
{
    protected $fillable = [
        'company_id',     // Company ID for the manufacturer
        'make',     // Make
    ];

    /**
     * Get the company associated with the yacht model.
     */
    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * Get the company associated with the yacht model.
     */
    public function models()
    {
        return $this->hasMany(YachtModel::class, 'make_id');
    }
}
