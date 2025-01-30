$.ajaxSetup({
  headers: {
    'X-CSRF-TOKEN': $('#csrf_id').val()
  }
});
var val = [
  { data: 'id', name: 'id', width: 40 },
  { data: 'name', name: 'name' },
  { data: 'alpha_2', name: 'alpha_2' },
  { data: 'alpha_3', name: 'alpha_3' },
  { data: 'code', name: 'code' },
  {
    data: 'region_name',
    name: 'region_name',
    orderable: true,
    searchable: false,
    render: function (data, type, column, meta) {
      if (column.region_name != undefined) {
          return column.region_name;
      }
      return '-';

    }
  },
  {
    data: 'subregion_name',
    name: 'subregion_name',
    orderable: true,
    searchable: false,
    render: function (data, type, column, meta) {
      if (column.subregion_name != undefined) {
          return column.subregion_name;
      }
      return '-';

    }
  },
];

$(function () {
  $('#adminTable').DataTable({
    "language": {
      "emptyTable": "No countries available"
    },
    paging: true,
    responsive: true,
    processing: true,
    "order": [[0, "desc"]],
    serverSide: true,
    ajax: 'list',
    columns: val,

  });
});
