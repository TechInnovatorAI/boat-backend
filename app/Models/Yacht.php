<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Yacht extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'spc_node_type_id',
        'item_id',
        'country_id',
        'catalog_model_id',
        'build_date',
        'country_id',
        'uom_system'
    ];

    protected $casts = [
        'build_date' => 'date',
    ];

    /**
     * Owner of the yacht
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Yacht model (can be custom or standard)
     */
    public function catalogModel() // this must NOT be called Model as this is a reserved term in laravel and functions will not work
    {
        return $this->belongsTo(CatalogModel::class, 'catalog_model_id');
    }

   /* public function catalogItem() //
    {
        return $this->belongsTo(SpcNodeType::class, 'spc_node_type_id');
    }*/

    public function spcType() //
    {
        return $this->belongsTo(SpcNodeType::class, 'spc_node_type_id');
    }

    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function yachtSystems()
    {
        return $this->hasMany(YachtSystem::class, 'system_id');
    }

    public function yachtCrew()
    {
        return $this->hasMany(YachtUser::class);
    }

    public function measurements()
    {
        return $this->hasMany(Measure::class);
    }

    public function documentNodes()
    {
        return $this->hasMany(YachtSystemNode::class)
            ->whereIn('spc_node_type_id', [13, 14]);
    }

    public function events() {
        return $this->morphMany(YachtEvent::class, 'eventable');
    }


    public function documents()
    {
        return $this->morphMany(spcNodeType::class, 'documentable');
    }
    public function yachtSystemNodes()
    {
        return $this->hasMany(YachtSystemNode::class, 'yacht_id');
    }

    public function parents()
    {
        return $this->hasMany(YachtSystemNode::class)
            ->whereNull('parent_id');
}
}