<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    protected $fillable = ['name', 'description'];

    public function team_has_roles()
    {
        return $this->hasMany(team_has_roles::class);
    }


}
