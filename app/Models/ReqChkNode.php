<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReqChkNode extends Model
{
    protected $fillable = [
        'req_node_id',
        'text',
        'sort_order',
    ];

    protected $casts = [

    ];

    public function reqNode()
    {
        return $this->belongsTo(ReqNode::class, 'req_node_id');
    }

}
