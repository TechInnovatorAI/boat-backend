<?php

namespace App\Http\Controllers;

use App\Models\Documentation;
use App\Helpers\DataTableHelper;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class DocumentationController extends Controller {

  public function __construct() {
    $this->middleware('auth');
  }

  /**
   *  Documentations List Page.
   */
  public function index(Request $request, $branch, $folder) {
    if ($request->ajax() and $request->isMethod('get')) {
      $data = $request->all();

      $conditions = [];
      if (isset($data['columns'][0]['search']['value']) and !empty($data['columns'][0]['search']['value'])) {
        $conditions = [['title', 'like', "%{$data['columns'][0]['search']['value']}%"]];
      }
      $conditions[] = array(
        'branch', $branch
      );
      $conditions[] = ['folder', $folder];
      if (isset($data['columns'][2]['search']['value']) and !empty($data['columns'][2]['search']['value'])) {
        $conditions[] = ['tag', $data['columns'][2]['search']['value']];
      }
      // Pagination Parameters
      $datatable = new DataTableHelper();
      $params = $datatable->paginateParams($data);
      $data['data'] = Documentation::where($conditions)->orderBy($params['orderColumn'], $params['orderDirection'])->limit($params['perpage'])->offset($params['offset'])->get();
      $data['recordsFiltered'] = $data['recordsTotal'] = Documentation::where($conditions)->count();
      $data['offset'] = $params['offset'];

      return response($data, 200, []);
    }
    $tags = Documentation::select('tag')->distinct()->where('branch', $branch)->get();
    $folders = Documentation::select('folder')->distinct()->where('branch', $branch)->where('folder', '!=', null)->get();
    $data['tags'] = $tags;
    $data['branch'] = $branch;

    return view('documentation.index', $data);
  }

  public function view($branch, $id) {
    $data['documentation'] = Documentation::where('id', $id)->first();

    return view('documentation.view', $data);
  }
}
