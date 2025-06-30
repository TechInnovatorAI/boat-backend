<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserRequirementSpecification extends Model
{

    // Polymorphic relation to the requirement item
    public function requirementItemable()
    {
        return $this->morphTo();
    }

    // Polymorphic relation to the specification item
    public function specificationItemable()
    {
        return $this->morphTo();
    }
}
