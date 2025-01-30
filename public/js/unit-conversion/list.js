$.ajaxSetup({
  headers: {
    'X-CSRF-TOKEN': $('#csrf_id').val()
  }
});
var val = [
  { data: 'id', name: 'id', width: 40 },
  {
    data: 'unit_id_from',
    name: 'unit_id_from',
    orderable: true,
    searchable: false,
    width: 200,
    render: function (data, type, column, meta) {
      return column?.unit_name_from;
    }
  },
  { data: 'conversion_factor', name: 'conversion_factor', width: 200 },
  {
    data: 'unit_id_to',
    name: 'unit_id_to',
    orderable: true,
    searchable: false,
    width: 200,
    render: function (data, type, column, meta) {
      return column?.unit_name_to;
    }
  },
];

val.push({ 
	data: 'approval_status', 
	name: 'approval_status',
	orderable: true,
	searchable: false,
	render: function (data, type, column, meta) {
		return column.approval_status ? '<span style="color: green;">Approved</span>' : '<span style="color: orange;">In review</span>';
	}
});

val.push({
  data: 'action',
  orderable: false,
  searchable: false,
  render: function (data, type, column, meta) {
    return '<a href="/unit-conversions/manage/'+column.id+'" class="btn btn-md btn-primary"> <i class="fa fa-gear"></i>&nbsp; Manage</a>';
  }
});

$(function () {
  $('#adminTable').DataTable({
    "language": {
      "emptyTable": "No unit conversions available, To add a new unit conversion click <a data-toggle='modal' data-target='#addUnitConversion'>here</a>"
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

$(document).on('submit','#form',function(e){
  e.preventDefault();
  var _this = $(this);
  var formData = new FormData($(this)[0]);
  $.ajax({
    type: "POST",
    url: "/unit-conversions/store",
    data: formData,
    processData: false,
    contentType: false,
    success: function(result){
      if (result.error != undefined) {
        $('.error-msg').html(result.error).removeClass('hidden');
      }else{
        $('#adminTable').DataTable().ajax.reload();
        $('#addUnitConversion').modal('toggle');
        $('.error-msg').html('').addClass('hidden');
        _this[0].reset();
      }
    }
  });
});
