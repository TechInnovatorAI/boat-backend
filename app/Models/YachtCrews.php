<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class YachtCrews extends Model
{
    protected $fillable = [
        'user_id',
        'yacht_id',
        'name',
        'status_id'
    ];

    /**
     * System of the yacht
     */
    public function yacht()
    {
        return $this->belongsTo(Yacht::class, 'yacht_id');
    }

    public function crewMember()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function status()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

}
