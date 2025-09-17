<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class YachtEventWork extends Model
{
    protected $fillable = [
        'event_id',
        'action_id',
        'description',
        'planned',
        'started_at',
        'completed_at',
        'performed_by'
    ];


}
