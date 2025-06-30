<?php

namespace App\Http\Controllers;

use App\Helpers\DataTableHelper;
use App\Models\Product;
use App\Models\CatalogDocument;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Response;

class DocumentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     *  Document List.
     */
    public function index(Request $request, $id)
    {
        if ($request->ajax() && isset($request->columns)) {
            $data = $request->all();
            $datatable = new DataTableHelper();
            $params = $datatable->paginateParams($data);
            $docs = Product::where('id', $id)->with('documents')->orderBy($params['orderColumn'], $params['orderDirection'])->limit($params['perpage'])->first();
            $data['data'] = $docs['documents'];

            $data['recordsFiltered'] = $data['recordsTotal'] = count($docs['documents']);
            $data['offset'] = $params['offset'];

            return response($data, 200, []);
        }
    }

    /**
     *  Document Store.
     */
    public function store(Request $request, $id)
    {
        if (!Storage::disk('local')->has('documents')) {
            Storage::makeDirectory('documents');
        }
        $documents = $request->file('documents');
        $docs = array();
        foreach ($documents as $document) {
            // Upload document to stoarge folder
            $fname = pathinfo(str_replace(" ", "-", trim($document->getClientOriginalName())), PATHINFO_FILENAME) . "-" . time() . "." . $document->getClientOriginalExtension();
            Storage::put("documents/$fname", $document->get());
            $doc = CatalogDocument::create([
                'name' => $fname,
            ]);
            $doc->product_document()->attach($id);
        }
        return response()->json([], 200);
    }

    /**
     *  Document Delete.
     */
    public function delete($brandId, $productId)
    {
        try {
            $doc = CatalogDocument::find($brandId);
            if ($doc) {
                if (Storage::disk('local')->has("documents/{$doc['name']}")) {
                    Storage::delete("documents/{$doc['name']}");
                }
                CatalogDocument::destroy($brandId);
                $doc->product_document()->detach($productId);
                return response()->json(['msg' => 'Deleted!'], 200);
            }
            return response()->json(['msg' => "Document ID not found"], 404);
        } catch (\Throwable $e) {
            return response()->json(['msg' => $e->getMessage()], 500);
        }
    }

    /**
     *  Document Delete.
     */
    public function download($id)
    {
        $doc = CatalogDocument::find($id);
        if (!Storage::disk('local')->has("documents/{$doc['name']}")) {
            return response()->json(['msg' => 'Document not exists on server'], 404);
        }
        $fpath = storage_path("app/documents/{$doc['name']}");
        $ext = \File::extension($doc['name']);
        return Response::download($fpath, "download.{$ext}", [
            'Content-Length: ' . filesize($fpath)
        ]);
    }
}
