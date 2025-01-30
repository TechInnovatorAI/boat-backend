$.ajaxSetup({
  headers: {
    'X-CSRF-TOKEN': $('#csrf_id').val()
  }
});
var val = [
  { data: 'id', name: 'id', width: 40 },
  { data: 'name', name: 'name' },
  { data: 'description', name: 'description' },
  { data: 'status',
    name:'status',
    orderable: true,
    searchable: false,
    render: function (data, type, column, meta) {
      return column.status ? "Active" : "Inactive";
    }
  },
  { data: 'url',
    name:'url',
    orderable: true,
    searchable: false,
    render: function (data, type, column, meta) {
      return '<img style="max-width: 100px; max-height: 100px;" src="/' + column.url + '">';
    }
  },
];

$(function () {
  $('#adminTable').DataTable({
    "image": {
      "emptyTable": "No images available"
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
