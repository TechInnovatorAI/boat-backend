
var val = [
  { data: 'id', name: 'id', width: 40 },
  { data: 'name', name: 'name' },
  { data: 'icd_code', name: 'icd_code' },
  { data: 'icd10_code', name: 'icd10_code' },
	{ data: 'type', name: 'type', orderable: true, 
		render: function (data, type, column, meta) {
			return column?.type?.charAt(0).toUpperCase() + column?.type?.slice(1);
		}
	},
  { data: 'status', name: 'status', orderable: true, 
		render: function (data, type, column, meta) {
		  return column.status ? '<span style="color: green;">Approved</span>' : '<span style="color: orange;">In review</span>';
		}
	}
];

val.push({
  data: 'action',
  orderable: false,
  searchable: false,
  render: function (data, type, column, meta) {
    return '<a href="/diagnoses-illness/manage/'+column.id+'" class="btn btn-md btn-primary"> <i class="fa fa-gear"></i>&nbsp; Manage</a>';
  }
});

$(function () {
  $('#adminTable').DataTable({
    "language": {
      "emptyTable": "No diagnoses illness available, To add a diagnoses illness click <a href='/master-assay/add'>here</a>"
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

$(document).on('submit','#form',function(e){
  e.preventDefault();
  var _this = $(this);
  var formData = new FormData($(this)[0]);
  $.ajax({
    type: "POST",
    url: "/diagnoses-illness/store",
    data: formData,
    processData: false,
    contentType: false,
    success: function(result){
      if (result.error != undefined) {
        $('.error-msg').html(result.error).removeClass('hidden');
      } else {
        $('#adminTable').DataTable().ajax.reload();
        $('#addDiagnosesIllness').modal('toggle');
        $('.error-msg').html('').addClass('hidden');
        _this[0].reset();
      }
    }
  });
});