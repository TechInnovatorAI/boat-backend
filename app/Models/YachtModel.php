<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class YachtModel extends Model
{
    protected $fillable = [
        'company_id',     // Company ID for the manufacturer
        'name',           // Name of the yacht model (e.g., "SuperSpeed 2000")
        'make_id',        // Make ID for the model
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

    public function make()
    {
        return $this->belongsTo(YachtMake::class, 'make_id');
    }
}
