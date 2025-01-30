
var val = [

  { data: 'id', name: 'id', width: 40 },
  { data: 'text', name: 'text' },
  { data: 'type', name: 'type' }
];
val.push({ 
	data: 'approval_status', 
	name: 'approval_status',
	orderable: true,
	searchable: false,
  width: 100,
	render: function (data, type, column, meta) {
		return column.approval_status ? '<span style="color: green;">Approved</span>' : '<span style="color: orange;">In review</span>';
	}
});
val.push({
  data: 'action',
  orderable: false,
  searchable: false,
  render: function (data, type, column, meta) {
    return '<a href="/language-text/manage/'+column.id+'" class="btn btn-md btn-primary"> \
    <i class="fa fa-gear"></i>&nbsp; Manage</a>\
    <a href="#" data-id="'+column.id+'" class="btn btn-md btn-danger delete"> \
    &nbsp;<i class="fa fa-trash"></i>&nbsp;  </a>';
  }
});

$(function () {
  $('#adminTable').DataTable({
    "language": {
      "emptyTable": "No language text available, To add a language text click <a href='/language-text/add'>here</a>"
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
$.ajaxPrefilter(function (options, originalOptions, jqXHR) { options.async = true; });
$.ajaxSetup({
  headers: {
    'X-CSRF-TOKEN': $('#csrf_id').val()
  }
});

$(document).on('click','.delete',function(e){
  var id = $(this).attr('data-id');
  e.preventDefault();
  swal({
  title: "Are you sure?",
  text: "Your will not be able to recover this record!",
  type: "warning",
  showCancelButton: true,
  confirmButtonClass: "btn-danger",
  confirmButtonText: "Yes, delete it!",
  closeOnConfirm: false
},
function(){
  $.ajax({
    type: "get",
    url: "/language-text/delete/"+id,
    success: function(result){
      if (result.success == true) {
        $('#adminTable').DataTable().ajax.reload(null, false);
        swal("Deleted!", "Language text deleted.", "success");
      }else{
        swal("Failed!", result.msg, "error");
      }
    }
  });
});
});
