<?php

namespace App\Services\Specifications;

use App\Models\SpcGroup;

class SpcGroupService
{
    public function getParentSpcGroups($perPage = 100)
    {
        return SpcGroup::whereNull('parent_id')
        ->orderBy('sort_order', 'asc')
        ->paginate($perPage);
    }
}
