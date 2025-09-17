<?php

namespace App\Http\Controllers\Yacht\Api;

use App\Models\Country;
use App\Models\User;
use App\Models\Yacht;
use App\Services\Catalog\CatalogMakeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class YachtCreate
{
        public function __invoke(User $User, Yacht $yacht, CatalogMakeService $makeService)
    {
        // $countries = Country::select('id', 'name')->get();
        $yachtMakes = $makeService->getYachtMakes();

        return response()->json([
            'makes'     => $yachtMakes,
        ]);
    }
}