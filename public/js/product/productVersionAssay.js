var val = [
  { data: 'id', name: 'id' , width: 40 },
  { data: 'master_assay_name', name: 'master_assay_name', width: 200   },
  { data: 'brand_name', name: 'brand_name', width: 200   },
  { data: 'product_name', name: 'product_name', width: 200   },
  { data: 'product_version', name: 'product_version', width: 200   },
];

val.push({
  data: 'action',
  orderable: false,
  searchable: false,
  render: function (data, type, column, meta) {
    return '<a href="/assay-template/manage/'+column.id+'" class="btn btn-md btn-primary"> <i class="fa fa-gear"></i>&nbsp; Manage</a>';
  }
});

$(function () {
  $('#adminTable').DataTable({
    "language": {
      "emptyTable": "No product available"
    },
    paging: true,
    responsive: true,
    processing: true,
    "order": [[0, "desc"]],
    serverSide: true,
    ajax: '',
    columns: val,
  });
});
$.ajaxPrefilter(function (options, originalOptions, jqXHR) { options.async = true; });
$.ajaxSetup({
  headers: {
    'X-CSRF-TOKEN': $('#csrf_id').val()
  }
});
