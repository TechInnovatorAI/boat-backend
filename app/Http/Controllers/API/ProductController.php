<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\BaseController;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\UserSettings;
use App\Models\CatalogUom;
use Illuminate\Support\Facades\Validator;

class ProductController extends BaseController
{
    /**
     * @OA\Get(
     *     path="/api/products-auth",
     *     tags={"Product"},
     *     summary="Get all products",
     *     description="Get all products",
     *     operationId="getProducts",
     *         security={{"token": {}}},
     *     @OA\Response(
     *       response=200,
     *       description="Products data",
     *     )
     * )
     */
    public function getProducts()
    {
        $currentUserId = auth('api')->user()->ID;
        $currentUserSettings = UserSettings::where('user_id', $currentUserId)->get()->first();

        $products = Product::with('brand.company', 'product_category', 'productAffiliates')
            ->orderBy('name', 'asc')
            ->where('approval_status', 1)
            ->get()
            ->toArray();

        $pieces = array_filter(explode(",", $currentUserSettings->product_favourites));

        foreach ($products as &$value) {
            $value['is_favourite'] = in_array($value['id'], $pieces) ? 1 : 0;
        }

        $apiMessage = trans('Products data auth');

        return $this->api_response($products, true, $apiMessage);
    }

    /**
     * @OA\Post(
     *     path="/api/products",
     *     tags={"Product"},
     *     summary="Get product by name",
     *     description="Get product by name",
     *     operationId="getProductByName",
     *         security={{"token": {}}},
     * 	   @OA\RequestBody(
     *       description="Input data format",
     *       @OA\MediaType(
     *         mediaType="application/x-www-form-urlencoded",
     *         @OA\Schema(
     *           type="object",
     *           @OA\Property(
     *             property="name",
     *             description="Name",
     *             type="name",
     *           )
     *         )
     *       )
     *     ),
     *     @OA\Response(
     *       response=200,
     *       description="Product data",
     *     ),
     *     @OA\Response(
     *       response=422,
     *       description="No data found",
     *     )
     * )
     */
    public function getProductByName(Request $request)
    {
        $productName = $request->name;

        $currentUserId = auth('api')->user()->ID;
        $currentUserSettings = UserSettings::where('user_id', $currentUserId)->get()->first();

        $pieces = array_filter(explode(",", $currentUserSettings->product_favourites));

        if ($productName) {
            if (strlen($productName) > 2 || strtolower($productName) === 'ph') {
                $productByName = Product::where('approval_status', 1)
                    ->with('brand.company', 'product_category', 'productAffiliates')
                    ->where([['name', 'LIKE', '%' . $productName . '%']])
                    ->orWhereHas('brand', function ($info) use ($productName) {
                        $info->where([['name', 'LIKE', '%' . $productName . '%']]);
                    })
                    ->orWhereHas('product_category', function ($info) use ($productName) {
                        $info->where([['name', 'LIKE', '%' . $productName . '%']]);
                    })
                    ->orderBy('name', 'asc')
                    ->get()
                    ->values()
                    ->toArray();
            } else {
                $apiMessage = trans('Name should have at least 3 characters.');

                return $this->api_response([], false, $apiMessage);
            }
        } else {
            $productByName = Product::with('brand.company', 'product_category', 'productAffiliates')
                ->where('approval_status', 1)
                ->orderBy('name', 'asc')
                ->get()
                ->values()
                ->toArray();
        }

        if (empty($productByName)) {
            $apiMessage = trans('No data found');

            return $this->api_response([], false, $apiMessage);
        } else {
            foreach ($productByName as &$value) {
                $value['is_favourite'] = in_array($value['id'], $pieces) ? 1 : 0;
            }
        }

        $apiMessage = trans('Product data');

        return $this->api_response($productByName, true, $apiMessage);
    }

    /**
     * @OA\Post(
     *     path="/api/products/favourite/{productId}",
     *     tags={"Product"},
     *     summary="Set product as favourite / not favourite",
     *     description="Set product as favourite / not favourite",
     *     operationId="setFavouriteProduct",
     *         security={{"token": {}}},
     * 		 @OA\Parameter(
     *       parameter="id",
     *         name="id",
     *         description="The ID specific to a product",
     *   		 @OA\Schema(
     *             type="integer"
     *         ),
     *         in="path",
     *         required=false
     *         ),
     * 	   @OA\RequestBody(
     *       description="Input data format",
     *       @OA\MediaType(
     *         mediaType="application/x-www-form-urlencoded",
     *         @OA\Schema(
     *           type="object",
     *           @OA\Property(
     *             property="is_favourite",
     *             description="Is favourite",
     *             type="is_favourite",
     *           )
     *         )
     *       )
     *     ),
     *     @OA\Response(
     *       response=200,
     *       description="Favourite product set as favourite / not favourite",
     *     ),
     *     @OA\Response(
     *       response=422,
     *       description="No data found",
     *     )
     * )
     */
    public function setFavouriteProduct(Request $request, $productId)
    {
        $currentUserId = auth('api')->user()->ID;

        $input = $request->all();
        $validator = Validator::make($input, [
            'is_favourite' => 'required',
        ]);

        if ($validator->fails()) {
            return $this->api_response([], false, $validator->errors()->first(), 422);
        }

        $currentProduct = Product::find($productId);

        if (isset($currentProduct)) {
            $currentUserSettings = UserSettings::where('user_id', $currentUserId)->get()->first();

            $pieces = array_filter(explode(",", $currentUserSettings->product_favourites));

            if ($input['is_favourite'] === '1') {
                $pieces[] = $productId;
            } else if ($input['is_favourite'] === '0') {
                if (($key = array_search($productId, $pieces)) !== false) {
                    unset($pieces[$key]);
                }
            }

            $uniqueArr = array_unique($pieces);
            $arrImplode = implode(',', $uniqueArr);
            $update = UserSettings::where('user_id', $currentUserId)->update([
                'product_favourites' => $arrImplode
            ]);

            if ($update && !empty($currentProduct)) {
                $apiMessage = trans('Favourite product set as ' . ($request->is_favourite ? 'favourite' : 'not favourite'));

                return parent::api_response([], true, $apiMessage);
            }
        }

        $apiMessage = trans('No data found');

        return parent::api_response([], false, $apiMessage);
    }

    /**
     * @OA\Get(
     *     path="/api/products-categories",
     *     tags={"Product"},
     *     summary="Get all product categories",
     *     description="Get all product categories",
     *     operationId="getProductCategories",
     *         security={{"token": {}}},
     *     @OA\Response(
     *       response=200,
     *       description="Product Categories data",
     *     )
     * )
     */
    public function getProductCategories()
    {
        $productCategories = ProductCategory::where('approval_status', 1)->get()->toArray();

        $apiMessage = trans('Product Categories data');

        return parent::api_response($productCategories, true, $apiMessage);
    }

    /**
     * @OA\Get(
     *     path="/api/product-categories/{id}",
     *     tags={"Product"},
     *     summary="Get product category by id",
     *     description="Get product category by id",
     *     operationId="getProductCategoryById",
     *         security={{"token": {}}},
     * 		 @OA\Parameter(
     *       parameter="id",
     *         name="id",
     *         description="The ID specific to a product category",
     *   		 @OA\Schema(
     *             type="integer"
     *         ),
     *         in="path",
     *         required=false
     *         ),
     *     @OA\Response(
     *       response=200,
     *       description="Product Category data",
     *     ),
     *     @OA\Response(
     *       response=422,
     *       description="No data found",
     *     )
     * )
     */
    public function getProductCategoryById($id)
    {
        $productCategoryById = ProductCategory::where('id', $id)->get()->toArray();

        if (empty($productCategoryById)) {
            $apiMessage = trans('No data found');

            return parent::api_response([], false, $apiMessage);
        }

        $apiMessage = trans('Product Category data');

        return parent::api_response($productCategoryById, true, $apiMessage);
    }
}
