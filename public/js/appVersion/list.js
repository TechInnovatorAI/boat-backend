$.ajaxSetup({
  headers: {
    'X-CSRF-TOKEN': $('#csrf_id').val()
  }
});

var val = [
  { data: 'id', name: 'id', width: 40 },
  { data: 'version', name: 'version' },
  { data: 'type', name: 'type' },
  { data: 'default', name: 'default' },
  { data: 'release_notes', name: 'release_notes', orderable: false,
		render: function (data, type, column, meta) {
			return column.release_notes.slice(0,50) + (column.release_notes.length > 50 ? '...' : '');
		}
	},
	{ data : 'created_at', name : 'created_at',orderable: true,
		render: function (data, type, column, meta) {
			const date = column?.created_at?.slice(0,16);

			return column?.created_at ? date?.replace('T', ' ') : "-";
		}
	},
	{ data : 'updated_at', name : 'updated_at',orderable: true,
		render: function (data, type, column, meta) {
			const date = column?.updated_at?.slice(0,16);

			return column?.updated_at ? date?.replace('T', ' ') : "-";
		}
	}
];
val.push({
  data: 'action',
  orderable: false,
  searchable: false,
  render: function (data, type, column, meta) {
    return '<a href="/app-version/manage/'+column.id+'" class="btn btn-md btn-primary"> <i class="fa fa-gear"></i>&nbsp; Manage</a>';
  }
});

$(function () {
  $('#adminTable').DataTable({
    "language": {
      "emptyTable": "No versions available, To add a new version click <a data-toggle='modal' data-target='#addVersion'>here</a>"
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
    url: "/app-version/store",
    data: formData,
    processData: false,
    contentType: false,
    success: function(result){
      if (result.error != undefined) {
        $('.error-msg').html(result.error).removeClass('hidden');
      }else{
        $('#adminTable').DataTable().ajax.reload();
        $('#addVersion').modal('toggle');
        $('.error-msg').html('').addClass('hidden');
        _this[0].reset();
      }
    }
  });
});