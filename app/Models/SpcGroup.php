<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SpcGroup extends Model
{
    protected $fillable = [
        'name',
        'description',
        'parent_id',
        'type',
        'can_select'
    ];

/*    public function items()
    {
        return $this->hasMany(ReqItem::class, 'req_spec_group_id');
    } */

    public function nodes()
    {
        return $this->hasMany(SpcNode::class, 'spc_group_id');
    }

    public function yachtSystemNodes()
    {
        return $this->hasMany(YachtSystemNode::class, 'spc_group_id');
    }

    public function parent()
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(self::class, 'parent_id');
    }

    public function translations()
    {
        return $this->morphMany(CatalogLang::class, 'langable');
    }

}