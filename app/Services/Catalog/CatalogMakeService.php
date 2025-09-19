<?php

namespace App\Services\Catalog;

use App\Models\CatalogMake;

class CatalogMakeService
{
    public function getYachtMakes()
    {
        return CatalogMake::allowedFor('yacht')
            ->orderBy('name')
            ->get();
    }

    /**
     * Generic helper: get makes allowed for any type/id.
     */
    public function getMakesFor(string $scopeType, $scopeId = null)
    {
        return CatalogMake::allowedFor($scopeType, $scopeId)
            ->orderBy('name')
            ->get();
    }

}