<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class YachtEventCheckItem extends Model
{
    protected $fillable = [
        'id',
        'event_id',
        'label',
        'required',
        'result_status_id',
        'comment',
        'sort_order'
    ];

    public function event() {
        return $this->belongsTo(YachtEvent::class, 'event_id');
    }

}
