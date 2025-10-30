<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\MasterAssay;
use App\Models\Result;
use App\Models\ResultMasterAssay;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\Models\CatalogUom;

class ReportsController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        if ($request->ajax() and $request->isMethod('post')) {
            $data = [];
            $resultsData = Result::where('user_id', $request->user)->get()->toArray();

            foreach ($resultsData as $key => $result) {
                $existingResultMasterAssay = ResultMasterAssay::where([['result_id', $result['id']], ['master_assay_id', $request->assay]])
                    ->with('uom', 'master_assay')
                    ->latest()
                    ->get()
                    ->toArray();

                $resultsMasterAssaysWithValues = $this->getValuesForResultsMasterAssays($existingResultMasterAssay, $result['product_id']);

                // , 'values.uom'

                if (!empty($resultsMasterAssaysWithValues)) {
                    $data[] = $resultsMasterAssaysWithValues;
                }
            }

            return response($data, 200, []);
        }

        $data['users'] = User::select('id', 'first_name', 'last_name', 'email')->where('user_status', 1)->orderBy('email')->get();
        $data['assays'] = MasterAssay::select('id', 'name')->get();

        return view('reports.index', $data);
    }


    public function getValuesForResultsMasterAssays($resultsMasterAssays, $productId)
    {
        $allResultsMasterAssays = [];

        if (isset($resultsMasterAssays)) {
            foreach ($resultsMasterAssays as $resultMasterAssayItem) {
                $newMasterAssay = $resultMasterAssayItem;

                $articles = \DB::table('assay_templates')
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
