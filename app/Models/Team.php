<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Traits\HasRoles;

class Team extends Model
{
    use HasFactory, HasRoles;

    protected $fillable = ['name', 'description'];

    public function team_has_roles()
    {
        return $this->hasMany(team_has_roles::class);
    }

    public function users()
    {
        return $this->belongsToMany(User::class);
    }
}
