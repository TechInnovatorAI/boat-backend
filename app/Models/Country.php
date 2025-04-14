<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Country extends Model
{
    use HasFactory;

    protected $table = 'countries';

    protected $fillable = [
        'name',
        'code',
        'alpha_2',
        'alpha_3',
        'region',
        'subregion'
    ];

    public function region()
    {
        return $this->belongsTo('App\Models\Region', 'region');
    }

    public function subregion()
    {
        return $this->belongsTo('App\Models\Subregion', 'subregion');
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }

    // Define the inverse of the relationship with yachts
    public function yachts()
    {
        return $this->hasMany(Yacht::class, 'country_of_origin_id');
    }
}
