var val = [
  { data: 'id', name: 'id', width: 40 },
  { data: 'name', name: 'name' },
  { data: 'description', name: 'description' },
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
    return '<a href="/product-category/manage/'+column.id+'" class="btn btn-md btn-primary"> <i class="fa fa-gear"></i>&nbsp; Manage</a>';
  }
});

$(function () {
  $('#adminTable').DataTable({
    "language": {
      "emptyTable": "No product category available, To add a product category click <a data-toggle='modal' href='' data-target='#addProduct'>here</a>"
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
$(document).on('submit','#form',function(e){
  e.preventDefault();
  var _this = $(this);
  var formData = new FormData($(this)[0]);
  $.ajax({
    type: "POST",
    url: "/product-category/store",
    data: formData,
    processData: false,
    contentType: false,
    success: function(result){
      if (result.error != undefined) {
        $('.error-msg').html(result.error).removeClass('hidden');
      }else{
        $('#adminTable').DataTable().ajax.reload();
        $('#addProductCategory').modal('toggle');
        $('.error-msg').html('').addClass('hidden');
        _this[0].reset();
      }
    }
  });
});
