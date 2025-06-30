<?php

namespace App\Http\Controllers;

use App\Models\AppConfiguration;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use App\Models\CatalogUom;
use Illuminate\Support\Facades\DB;

class BaseController extends Controller
{
    public function __construct(Request $request)
    {
        $this->middleware(function ($request, $next) {
            $currentUser = auth('api')->user();

            if ($currentUser && $currentUser->user_status === 0) {
                $apiMessage = 'User is deleted';

                $payload = [
                    'status' => false,
                    'message' => $apiMessage,
                    'data' => [],
                    'type' => 'userDeleted'
                ];

                return response()->json($payload, 403);
            }

            if (!auth('api')->check()) {
                $apiMessage = 'User is not logged in';

                $payload = [
                    'status' => false,
                    'message' => $apiMessage,
                    'data' => [],
                    'type' => 'invalidCredential'
                ];

                return response()->json($payload, 401);
            }

            $appStatus = AppConfiguration::where('key', 'app_status')->get()->first();

            if (!$appStatus['value']) {
                $apiMessage = 'App in maintenance mode';

                $payload = [
                    'status' => false,
                    'message' => $apiMessage,
                    'data' => [],
                    'type' => 'maintenanceMode'
                ];

                return response()->json($payload, 503);
            }

            return $next($request);
        });
    }

    public function api_response($data, $success = true, $message = null, $status = 200, $type = null)
    {
        if (is_object($data)) {
            $data = $data->toArray();
        }

        $payload = [
            'status' => $success,
            'message' => $message,
            'data' => $data,
            'type' => $type
        ];

        return response()->json($payload, $status);
    }

    public function getValuesForResults($results)
    {
        $allResults = [];

        foreach ($results as $resultItem) {
            $newResultItem = $resultItem;

            $allResultMasterAssays = $resultItem['result_master_assays'];

            if (isset($allResultMasterAssays)) {
                $arr = [];

                foreach ($allResultMasterAssays as $resultMasterAssayItem) {
                    $newMasterAssay = $resultMasterAssayItem;

                    $articles = DB::table('assay_templates')
                        ->select('assay_item_template_units.*')
                        ->join('assay_item_templates', 'assay_item_templates.assay_template_id', '=', 'assay_templates.id')
                        ->join('assay_item_template_units', 'assay_item_template_units.assay_item_template_id', '=', 'assay_item_templates.id')
                        ->where('assay_templates.product_id', $newResultItem['product_id'])
                        ->where('assay_templates.master_assay_id', $newMasterAssay['master_assay_id'])
                        // ->where('assay_item_templates.positionNo', ($newMasterAssay['column_position'] + 1))
                        ->where('assay_item_templates.positionNo', $newMasterAssay['column_position'])
                        ->get();

                    $newArticles = [];

                    if (isset($articles)) {
                        foreach ($articles as $articlesItem) {
                            $articleObj = $articlesItem;

                            $articleObj->uom = CatalogUom::find($articlesItem->unit_id);
                            $newArticles[] = $articleObj;
                        }
                    }

                    $newMasterAssay['values'] = $newArticles;

                    $arr[] = $newMasterAssay;
                }

                $newResultItem['result_master_assays'] = $arr;
            }

            $allResults[] = $newResultItem;
        }

        return $allResults;
    }

    public function getValuesForResultsMasterAssays($resultsMasterAssays, $productId)
    {
        $allResultsMasterAssays = [];

        if (isset($resultsMasterAssays)) {
            foreach ($resultsMasterAssays as $resultMasterAssayItem) {
                $newMasterAssay = $resultMasterAssayItem;

                $articles = DB::table('assay_templates')
                    ->select('assay_item_template_units.*')
                    ->join('assay_item_templates', 'assay_item_templates.assay_template_id', '=', 'assay_templates.id')
                    ->join('assay_item_template_units', 'assay_item_template_units.assay_item_template_id', '=', 'assay_item_templates.id')
                    ->where('assay_templates.product_id', $productId)
                    ->where('assay_templates.master_assay_id', $newMasterAssay['master_assay_id'])
                    // ->where('assay_item_templates.positionNo', ($newMasterAssay['column_position'] + 1))
                    ->where('assay_item_templates.positionNo', $newMasterAssay['column_position'])
                    ->get();

                $newArticles = [];

                if (isset($articles)) {
                    foreach ($articles as $articlesItem) {
                        $articleObj = $articlesItem;

                        $articleObj->uom = CatalogUom::find($articlesItem->unit_id);
                        $newArticles[] = $articleObj;
                    }
                }

                $newMasterAssay['values'] = $newArticles;

                $allResultsMasterAssays[] = $newMasterAssay;
            }
        }

        return $allResultsMasterAssays;
    }
}
