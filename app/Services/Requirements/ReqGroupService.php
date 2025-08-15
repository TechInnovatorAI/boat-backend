<?php

namespace App\Services\Requirements;

use App\Models\ReqGroup;

class ReqGroupService
{
    public function getParentReqCategories($perPage = 100)
    {
        return ReqGroup::whereNull('parent_id')
        ->where('type', 'requirement')
        ->orderBy('sort_order', 'asc')
        ->paginate($perPage);
    }
}
