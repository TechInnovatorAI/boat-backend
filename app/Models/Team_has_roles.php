<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Contracts\Role;


class Team_has_roles extends Model
{
    public function team()
    {
        $this->belongsTo(Team::class);
    }

    public function roles()
    {
        $this->belongsTo(Role::class);
    }
}
