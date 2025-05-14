<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class YachtCrew extends Model
{
    protected $fillable = [
        'yacht_id',
        'user_id',
    ];

    /**
     * System of the yacht
     */
    public function yacht()
    {
        return $this->belongsTo(Yacht::class, 'yacht_id');
    }

    public function crew()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    
}
