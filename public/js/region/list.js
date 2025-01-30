$.ajaxSetup({
  headers: {
    'X-CSRF-TOKEN': $('#csrf_id').val()
  }
});
var val = [
  { data: 'id', name: 'id', width: 40 },
  { data: 'name', name: 'name' },
  { data: 'code', name: 'code' },
];

$(function () {
  $('#adminTable').DataTable({
    "language": {
      "emptyTable": "No region available"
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
