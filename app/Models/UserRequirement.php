<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class UserRequirement extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'requirementable_id',
        'requirementable_type',
        'status_id',
    ];

    public function userRequirementSpecifications()
    {
        return $this->morphMany(UserRequirementSpecification::class, 'requirementItemable');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function status()
    {
        return $this->belongsTo(Status::class);
    }

    public function specifications()
    {
        return $this->belongsToMany(Specification::class, 'requirement_specification');
    }

    public function requirementCategory()
    {
        return $this->belongsToMany(RequirementCategory::class, 'requirement_category');
    }

}