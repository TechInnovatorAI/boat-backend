<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\BaseController;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\AssayTemplate;
use App\Models\CatalogUom;
use Illuminate\Support\Facades\Validator;
use Illuminate\Routing\Controller;

class ProductNoAuthController extends Controller
{
    public function api_response($data, $success = true, $message = null, $status = 200, $type = null)
    {
        if (is_object($data)) {
            $data = $data->toArray();
        } else if (empty($data)) {
            $data = (object)$data;
        }

        $payload = [
            'status' => $success,
            'message' => $message,
            'data' => $data,
            'type' => $type
        ];

        return response()->json($payload, $status);
    }

    /**
     * @OA\Get(
     *     path="/api/products",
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
        $products = Product::with('brand.company', 'product_category', 'productAffiliates')
            // ->join('brands', 'brands.id', '=', 'brand_id')
            // ->orderBy('brand.name', 'asc')
            ->orderBy('name', 'asc')
            ->where('approval_status', 1)
            ->get()
            ->toArray();

        $apiMessage = trans('Products data');

        return $this->api_response($products, true, $apiMessage);
    }

    /**
     * @OA\Get(
     *     path="/api/products/{id}",
     *     tags={"Product"},
     *     summary="Get product by id",
     *     description="Get product by id",
     *     operationId="getProductById",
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
    public function getProductById($id)
    {
        $productById = Product::where('id', $id)->with('brand.company', 'product_category', 'productAffiliates')->get()->toArray();

        if (empty($productById)) {
            $apiMessage = trans('No data found');

            return $this->api_response([], false, $apiMessage);
        }

        $apiMessage = trans('Product data');

        return $this->api_response($productById, true, $apiMessage);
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
        }

        $apiMessage = trans('Product data');

        return $this->api_response($productByName, true, $apiMessage);
    }

    /**
     * @OA\Get(
     *     path="/api/chart/{productId}",
     *     tags={"Product"},
     *     summary="Get chart by product id",
     *     description="Get chart by product id",
     *     operationId="getChart",
     *         security={{"token": {}}},
     * 		 @OA\Parameter(
     *       parameter="productId",
     *         name="productId",
     *         description="The ID specific to a product",
     *   		 @OA\Schema(
     *             type="integer"
     *         ),
     *         in="path",
     *         required=false
     *         ),
     *     @OA\Response(
     *       response=200,
     *       description="Chart data",
     *     ),
     *     @OA\Response(
     *       response=422,
     *       description="No data found",
     *     )
     * )
     */
    public function getChart($productId)
    {
        $apiMessage = trans('Chart data');

        $assays = AssayTemplate::with('assayItemTemplates', 'assayItemTemplates.unitValue.unit_data', 'product', 'master')
            ->where('product_id', $productId)
            ->orderBy('positionNo')
            ->get();

        if (empty($assays) || count($assays) === 0) {
            $apiMessage = trans('No data found');

            return $this->api_response([], true, $apiMessage);
        }

        foreach ($assays as $assay) {
            // [2024-02-06 10:34:42] local.ERROR: Attempt to read property "name" on null {"exception":"[object] (ErrorException(code: 0): Attempt to read property \"name\" on null at /var/www/html/app/Http/Controllers/API/ProductNoAuthController.php:224)
            $assay['default_uom_name'] = CatalogUom::find($assay->default_uom)->name;
        }

        return $this->api_response($assays, true, $apiMessage);
    }
}
