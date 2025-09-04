<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReqNode extends Model
{
    protected $fillable = [
        'req_group_id',
        'parent_id',
        'node',
        'sort_order',
        'can_link',
    ];

    protected $casts = [
        'can_link' => 'boolean',
    ];

    public function parent()
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(self::class, 'parent_id')->orderBy('sort_order');
    }

    public function group()
    {
        return $this->belongsTo(ReqGroup::class, 'req_group_id', 'id');
    }

    public function texts()
    {
        return $this->hasMany(ReqText::class, 'req_node_id');
    }

    public function requirements()
    {
        return $this->morphMany(UserRequirement::class, 'App/Regulation', 'requirementable');
    }

    public function reqChks()
    {
        return $this->hasMany(ReqChkNode::class, 'req_node_id', 'id')
            ->orderBy('sort_order');
    }
}
