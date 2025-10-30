<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CatalogCompany extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',           // Name of the company
    ];

    public function emails()
    {
        return $this->morphMany(CatalogEmail::class, 'emailable');
    }

    public function primaryEmail()
    {
        return $this->morphOne(CatalogEmail::class, 'emailable')->where('primary', true);
    }

    public function yachtModels()
    {
        return $this->hasMany(CatalogModel::class);
    }

    /**
     * Get the yachts associated with the company.
     */
    public function yachts()
    {
        return $this->hasMany(Yacht::class);
    }

    public function addedByUsers()
    {
        return $this->morphToMany(User::class, 'contactable', 'user_contacts');
    }

    // Can be accessed via $model->display_name
    public function getDisplayNameAttribute(): string
    {
        return $this->name;
    }

    public function getContactTypeAttribute(): string
    {
        return 'Company';
    }

}
