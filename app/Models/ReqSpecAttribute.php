<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReqSpecAttribute extends Model
{
    protected $fillable = [
        'req_spec_group_id',
        'attribute_id',
        'value_id',
        'value_type',
    ];

    public function value()
    {
        return $this->morphTo();
    }

}