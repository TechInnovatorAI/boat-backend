<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActionLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'item_id',
        'entityType',
        'actionType',
        'value',
        'details'
    ];

    protected $table = 'action_log';

    public function user()
    {
        return $this->belongsTo('App\Models\User', 'user_id');
    }
}
