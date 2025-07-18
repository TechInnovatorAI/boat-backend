<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReqSpecGroup extends Model
{
    protected $fillable = [
        'name',
        'description',
    ];

    public function items()
    {
        return $this->hasMany(ReqSpecItem::class, 'req_spec_group_id');
    }

    public function nodes()
    {
        return $this->hasMany(ReqSpecNode::class, 'req_spec_item_id');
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