<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReqGroup extends Model
{
    protected $fillable = [
        'name',
        'description',
    ];

    public function items()
    {
        return $this->hasMany(ReqItem::class, 'req_spec_group_id');
    }

    public function nodes()
    {
        return $this->hasMany(ReqNode::class, 'req_group_id');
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