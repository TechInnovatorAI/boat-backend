<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Yacht extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'yacht_model_id',
        'build_date',
    ];

    /**
     * Owner of the yacht
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Yacht model (can be custom or standard)
     */
    public function yachtModel()
    {
        return $this->belongsTo(YachtModel::class);
    }

    // Define the relationship with the Country model
    public function countryOfOrigin()
    {
        return $this->belongsTo(Country::class, 'country_of_origin_id');
    }
}
