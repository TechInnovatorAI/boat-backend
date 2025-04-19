<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class YachtModel extends Model
{
    protected $fillable = [
        'name',           // Name of the yacht model (e.g., "SuperSpeed 2000")
        'company_id',     // Company ID for the manufacturer
        'country_id',     // Country of build
        'is_custom',      // Flag to mark if the model is custom or standard
    ];

    /**
     * Get the company associated with the yacht model.
     */
    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * Get the yachts associated with the yacht model.
     */
    public function yachts()
    {
        return $this->hasMany(Yacht::class);
    }

    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id');
    }
}
