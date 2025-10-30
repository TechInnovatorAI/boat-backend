<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

// use Spatie\Permission\Models\Role;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    protected function getDefaultGuardName(): string
    {
        return 'web';
    }

    protected $guard_name = ['web', 'api'];

    public function guardName()
    {
        return ['web', 'admin'];
    }
//    protected $guard_name = 'web';
//    public $guard_name = 'api';
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $dates = ['created_at', 'updated_at', 'reset_hash_expiry'];

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'first_name',
        'last_name',
        'display_name',
        'dob',
        'phone',
        'email',
        'password',
        'subscriber_id',
        'country_id',
        'language_id',
        'current_team_id',
        'signin_method',
        'verify_token'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'verify_token'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'reset_hash_expiry' => 'datetime',
    ];

    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function language()
    {
        return $this->belongsTo(Language::class);
    }

    public function currentTeam()
    {
        return $this->belongsTo(Team::class, 'current_team_id', 'id');
    }

    public function userImage()
    {
        return $this->hasOne('App\Models\Image', 'profile_img');
    }

    public function userPermissions()
    {
        return $this->hasMany(Permission::class, 'id');
    }

    public function teams()
    {
        return $this->belongsToMany(Team::class, 'model_has_teams', 'user_id', 'team_id');
    }

    public function yachts()
    {
        return $this->hasMany(Yacht::class);
    }

    public function yachtMember()
    {
        return $this->hasMany(YachtUser::class);
    }

    public function contacts()
    {
        return $this->morphedByMany(User::class, 'contactable', 'user_contacts')
            ->withTimestamps();
    }

    public function companyContacts()
    {
        return $this->morphedByMany(CatalogCompany::class, 'contactable', 'user_contacts')
            ->withTimestamps();
    }

    public function addedByUsers()
    {
        return $this->morphToMany(User::class, 'contactable', 'user_contacts');
    }

    public function getDisplayNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }

    public function getContactTypeAttribute(): string
    {
        return 'Person';
    }

    public function documents()
    {
        return $this->morphMany(CatalogDocument::class, 'documentable');
    }

    public function performs()
    {
        return $this->hasMany(EventWork::class, 'performed_by');
    }
}
