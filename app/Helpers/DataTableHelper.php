<?php

namespace App\Helpers;

class DataTableHelper {
  public function paginateParams($data) {
    $perpage = (int) $data['length'];
    $page = ((int) $data['start'] / $perpage) + 1;
    $offset = ($page * $perpage) - ($perpage);
    $offset = $offset != 1 ? $offset : 0;
    return [
      'perpage' => $perpage,
      'page' => $page,
      'offset' => $offset,
      'orderColumn' => isset($data['order'][0]['column']) ? $data['columns'][$data['order'][0]['column']]['name'] : 'id',
      'orderDirection' => isset($data['order'][0]['dir']) ? $data['order'][0]['dir'] : 'desc',
    ];
  }
}
