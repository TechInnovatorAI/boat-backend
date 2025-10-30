<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SpcNodeAttribute extends Model
{
    protected $fillable = [
        'spc_group_id',
        'spc_node_type_id',
        'parent_id',
        'catalog_item_id',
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
        return $this->belongsTo(SpcGroup::class, 'spc_group_id', 'id');
    }

   public function texts()
    {
        return $this->hasMany(SpcText::class, 'spc_node_id');
    }

    public function spcNodes()
    {
        return $this->hasMany(SpcNodeAttributeValue::class, 'spc_node_id');
    }

    public function item()
    {
        return $this->belongsTo(CatalogItem::class, 'catalog_item_id', 'id');
    }

    public function type()
    {
        return $this->belongsTo(SpcNodeType::class, 'spc_node_type_id', 'id');
    }

    public function scopeParents($q)
    {
        return $q->whereNull('parent_id');
    }

    public function scopeForGroup($q, int $groupId)
    {
        return $q->where('spc_group_id', $groupId);
    }
    /*  public function specifications()
      {
          return $this->morphMany(UserRequirement::class, 'App/Regulation', 'requirementable');
      } */
}
