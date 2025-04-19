<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Yacht extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'yacht_model_id',
        'country_id',
        'build_date',
    ];

    protected $casts = [
        'build_date' => 'date',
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
    public function country()
    {
        return $this->belongsTo(Country::class);
    }
}
