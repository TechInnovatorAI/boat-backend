<?php

namespace App\Http\Controllers;

use App\Helpers\DataTableHelper;
use App\Models\MasterAssay;
use App\Models\AssayTemplate;
use App\Models\AssayTemplateUnit;
use App\Models\AssayItemTemplateUnit;
use App\Models\AssayItemTemplate;
use App\Models\LanguageText;
use App\Models\Product;
use App\Models\Image;
use App\Models\CatalogUom;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Response;
use App\Models\ActionLog;

class AssayTemplateController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     *  AssayTemplate List.
     */
    public function index(Request $request, $id)
    {
        if ($request->ajax() && isset($request->columns)) {
            $data = $request->all();
            $datatable = new DataTableHelper();
            $params = $datatable->paginateParams($data);
            $data['data'] = AssayTemplate::with('master', 'itemUnits', 'assayItemTemplates')->where('product_id', $id)->orderBy('positionNo', 'asc')->limit($params['perpage'])->get();
            $data['recordsFiltered'] = $data['recordsTotal'] = AssayTemplate::where('product_id', $id)->count();
            $data['offset'] = $params['offset'];
            return response($data, 200, []);
        }
    }

    /**
     *  AssayTemplate Store.
     */
    public function store(Request $request, $id)
    {
        if ($request->isMethod('post')) {
            $data = $request->all();
            $validator = Validator::make($data, [
                'master_assay_id' => 'required'
            ]);

            if ($validator->fails()) {
                return response()->json(['error' => $validator->errors()->first()], 200);
            }

            $assay = new AssayTemplate();
            $assay->master_assay_id = $data['master_assay_id'];
            $assay->assay_label = $data['assay_label'];
            $assay->product_id = $id;
            $last = AssayTemplate::where('product_id', $id)->max('positionNo');
            $assay->positionNo = $last + 1;

            if ($assay->save()) {
                ActionLog::create([
                    'user_id' => auth()->user()->id,
                    'item_id' => $assay->id,
                    'entityType' => 'assayTemplate',
                    'actionType' => 'add',
                    'value' => $data['assay_label'],
                    'details' => 'New assay template added with id ' . $assay->id . ' for product id ' . $id,
                ]);

                $assay->itemUnits()->attach($data['uom']);

                return response()->json(['msg' => 'Data type added successfully!'], 200);
            }
        }
    }

    /**
     *  AssayTemplate Manage.
     */
    public function manage(Request $request, $id)
    {
        if ($request->isMethod('post')) {
            $data = $request->all();
            $validator = Validator::make($data, [
                'master_assay_id' => 'required',
                'assay_time' => 'required'
            ]);

            if ($validator->fails()) {
                return response()->json(['error' => $validator->errors()->first()], 200);
            }

            $assayTemplate = AssayTemplate::find($id);
            $assayTemplate->master_assay_id = $data['master_assay_id'];
            $assayTemplate->unit_conversion_base = $data['unit_conversion_base'];
            $assayTemplate->assay_time = $data['assay_time'];
            $assayTemplate->assay_label = $data['assay_label'];
            $update = $assayTemplate->save();

            if ($update) {
                ActionLog::create([
                    'user_id' => auth()->user()->id,
                    'item_id' => $id,
                    'entityType' => 'assayTemplate',
                    'actionType' => 'update',
                    'value' => '-',
                    'details' => 'Assay template id ' . $id . ' updated',
                ]);

                $assayTemplate = AssayTemplate::with('master', 'itemUnits', 'unitConversionBaseData')->find($id);
                $assayTemplate->units = CatalogUom::get();
                return response()->json(['msg' => 'Assay template updated successfully!', 'data' => $assayTemplate], 200);
            }
        }

        // VIEW manage page
        $assayTemplate = AssayTemplate::with('master', 'unitConversionBaseData')->find($id);

        // set all master assay units
        $masterAssayUnits = AssayTemplate::where('master_assay_id', $assayTemplate->master_assay_id)->with('itemUnits')->get()->toArray();

        $currentUnits = AssayTemplateUnit::where('assay_template_id', $id)->with('unit')->pluck('unit_id');

        $unitAssayArr = [];
        foreach ($masterAssayUnits as $masterUnits) {
            foreach ($masterUnits['item_units'] as $itemUnit) {
                $unitAssayArr[] = $itemUnit['id'];
            }
        }

        $arrUnique = array_unique($unitAssayArr);

        $exceptArrUnique = array_diff($arrUnique, array(7));

        $currentUnitsArr = [];
        foreach ($currentUnits as $currentUnitItem) {
            $currentUnitsArr[] = $currentUnitItem;
        }

        $arrUnitCurrent = array_merge([$assayTemplate->unit_conversion_base, 7]);
        $finalArray = array_diff($arrUnique, $arrUnitCurrent);

        $qualitativeExists = count($arrUnique) == count($exceptArrUnique) + 1;

        $data = array();
        $data['qualitativeExists'] = $qualitativeExists;
        $data['unitMasterAssay'] = CatalogUom::findMany($finalArray);
        $data['unitsEdit'] = CatalogUom::findMany($exceptArrUnique);
        $data['baseUnit'] = CatalogUom::find($assayTemplate->unit_conversion_base);
        $data['units'] = AssayTemplateUnit::where('assay_template_id', $id)->with('unit')->get();
        $data['templates'] = AssayItemTemplate::where('assay_template_id', $id)->orderBy('positionNo', 'asc')->with('unitValue')->get();
        $data['images'] = Image::pluck('name', 'id');
        $data['descriptions'] = LanguageText::where('parent_id', 0)->where('approval_status', 1)->where('type', 'AssayItemTemplate')->pluck('text', 'id');
        $data['assayTemplate'] = $assayTemplate;
        $data['master_assays'] = MasterAssay::pluck('name', 'id');
        $data['product'] = Product::find($assayTemplate->product_id);
        $data['id'] = $id;

        return view('product.assayTemplate.manage', $data);
    }

    /**
     *  AssayTemplate column store.
     */
    public function columnStore(Request $request, $id)
    {
        $data = $request->all();
        if ($request->isMethod('post')) {
            $sortOrder = [];
            $responseIds = [];

            foreach ($data['data'] as $key => $input) {
                if (isset($input['id']) && !empty($input['id'])) {
                    $assayItemTemplate = AssayItemTemplate::find($input['id']);
                } else {
                    $assayItemTemplate = new AssayItemTemplate();
                }

                $assayItemTemplate->description_id = $input['description_id'] ? $input['description_id'] : 0;
                $assayItemTemplate->image_id = $input['image_id'] ? $input['image_id'] : 0;
                $assayItemTemplate->background_color = $input['background_color'];
                $assayItemTemplate->background_color_second = isset($input['background_color_second']) ? $input['background_color_second'] : null;
                $assayItemTemplate->background_color_third = isset($input['background_color_third']) ? $input['background_color_third'] : null;
                $assayItemTemplate->text_color = $input['text_color'];
                $assayItemTemplate->visible = isset($input['visible']) ? $input['visible'] : 0;
                $assayItemTemplate->read_only = isset($input['read_only']) ? $input['read_only'] : 0;
                $assayItemTemplate->assay_template_id = $id;
                $assayItemTemplate->save();
                $responseIds[] = $assayItemTemplate->id;
                $sortOrder[] = $assayItemTemplate->id;

                $unit = $input['unit'];
                $unitGraph = $input['unit_graph'];

                AssayItemTemplateUnit::where('assay_item_template_id', $assayItemTemplate->id)->delete();

                if (!is_null($unit)) {
                    foreach ($unit as $Id1 => $value1) {
                        $existingAssayItemTemplateUnit = AssayItemTemplateUnit::where([['assay_item_template_id', $assayItemTemplate->id], ['unit_id', $Id1]])->get()->first();

                        if ($existingAssayItemTemplateUnit) {
                            $existingAssayItemTemplateUnit->label = !is_null($value1) ? $value1 : '';
                            $existingAssayItemTemplateUnit->save();
                        } else {
                            $assayTemplateUnit = new AssayItemTemplateUnit();
                            $assayTemplateUnit->assay_item_template_id = $assayItemTemplate->id;
                            $assayTemplateUnit->label = !is_null($value1) ? $value1 : '';
                            $assayTemplateUnit->unit_id = $Id1;
                            $assayTemplateUnit->save();
                        }
                    }
                }

                if (isset($unitGraph)) {
                    foreach ($unitGraph as $Id2 => $value2) {
                        $existingAssayItemTemplateUnit = AssayItemTemplateUnit::where([['assay_item_template_id', $assayItemTemplate->id], ['unit_id', $Id2]])->get()->first();

                        if ($existingAssayItemTemplateUnit) {
                            $existingAssayItemTemplateUnit->value_graph = $value2 ? $value2 * 100 : 0;
                            $existingAssayItemTemplateUnit->save();
                        } else {
                            $assayTemplateUnit = new AssayItemTemplateUnit();
                            $assayTemplateUnit->assay_item_template_id = $assayItemTemplate->id;
                            $assayTemplateUnit->value_graph = $value2 ? $value2 * 100 : 0;
                            $assayTemplateUnit->unit_id = $Id2;
                            $assayTemplateUnit->save();
                        }
                    }
                }
            }

            $this->sorting($sortOrder);

            return $responseIds;
        }
    }

    public function sorting($sortOrder)
    {
        foreach ($sortOrder as $sort => $id) {
            AssayItemTemplate::where('id', $id)->update(['positionNo' => $sort + 1]);
        }
        return true;
    }

    /**
     *  AssayTemplate AssayTemplateDelete.
     */
    public function delete($id)
    {
        $template = AssayTemplate::find($id);
        $template->delete();

        ActionLog::create([
            'user_id' => auth()->user()->id,
            'item_id' => $id,
            'entityType' => 'assayTemplate',
            'actionType' => 'remove',
            'value' => '-',
            'details' => 'Assay template id ' . $id . ' removed',
        ]);

        return response()->json(['msg' => 'Assay deleted successfully!'], 200);
    }

    /**
     *  AssayTemplate AssayTemplateColumnDelete.
     */
    public function columnDelete($id)
    {
        $template = AssayItemTemplate::find($id);
        $template->template_units()->detach();
        $template->delete();

        return true;
    }

    /**
     *  AssayTemplate Row Reorder.
     */
    public function rowReorder(Request $request, $id)
    {
        if ($request->isMethod('post')) {
            $data = $request->all();

            if (!empty($data)) {
                foreach ($data as $key => $order) {
                    AssayTemplate::where('id', $order['id'])->update(['positionNo' => $order['itemorder']]);
                }
            }

            return response()->json(['msg' => 'Data reorder successfully!'], 200);
        }
    }

    /**
     *  AssayTemplate Row Reorder.
     */
    public function check(Request $request)
    {
        if ($request->isMethod('post')) {
            $data = $request->all();
            if (!empty($data)) {
                $assay = AssayTemplate::find($data['id']);
                $assay->default_uom = $data['unitid'];
                $assay->save();
            }
            return response()->json(['msg' => 'Data type set as default successfully!'], 200);
        }
    }
}
