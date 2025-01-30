approval={ data : 'approval_status', name : 'approval_status', width: 100, orderable: true,
searchable: false,
render: function (data, type, column, meta) {
  if (column.approval_status == 1){
    return '<span style="color: green;">Approved</span>';
  } else {
    return '<span style="color: orange;">In review</span>';
    // var arr = [];
    // if(column.approved_by !=0 ){
    //   strVale = column.approved_by;
    //   var strings = [];
    //   if (strVale.length) {
    //     strings = strVale.split(",");
    //   }
    //   for (var i=0; i<strVale.length; i++)
    //   arr.push( + strings[i] );
    //   if (arr.indexOf(',') == -1){
    //     if(arr[0]== user_id){
    //       return '<span>Pending</span>';
    //     }else{
    //       return '<a href="#" class="btn btn-md btn-success approve" data-id="'+column.id+'">Approve</a>';
    //     }
    //   }else{
    //     return '<a href="#" class="btn btn-md btn-success approve" data-id="'+column.id+'">Approve</a>';
    //   }
    // }else{
    //   return '<a href="#" class="btn btn-md btn-success approve" data-id="'+column.id+'">Approve</a>';
    // }
  }
},
};

var val =[{ data : 'id', name : 'id', width: 40 },
{ data : 'name', name : 'name'},
{ data : 'description' , name : 'description', orderable: false}];

val.push(approval);

val.push({
	data: 'action',
	orderable: false,
	searchable: false,
	render: function (data, type, column, meta) {
		return '<a href="'+brand_edit_url+'/'+column.id+'" class="btn btn-md btn-primary"><i class="fa fa-gear"></i>&nbsp; Manage </a> ';
	}
});

$(function(){
  $('#adminTable').DataTable( {
    "language": {
      "emptyTable": "No brands available, To add a brand click <a data-toggle='modal' data-target='#addBrand'>here</a>"
    },
    paging       : true,
    processing : true,
    serverSide : true,
    "order"    : [[ 0, "desc" ]],
    ajax       :  'list',
    columns :  val
  });
});

$(document).on('click','.btn-del',function(e){
  e.preventDefault();
  var _this = $(this);
  swal({
    title: "Are you sure?",
    text: "Your will not be able to recover this row!",
    type: "warning",
    showCancelButton: true,
    confirmButtonClass: "btn-danger",
    confirmButtonText: "Yes, delete it!",
    closeOnConfirm: false
  },
  function(){
    $.ajax({
      type: "get",
      url: "/del_brand/"+_this.attr('data-id'),
      success: function(result){
        $('#adminTable').DataTable().ajax.reload();
        swal("Deleted!", "Your imaginary file has been deleted.", "success");
      }
    });

  });
});

$(document).on('submit','#form',function(e){
  e.preventDefault();
  var _this = $(this);
  var formData = new FormData($(this)[0]);
  $.ajax({
    type: "POST",
    url: "/brand/store",
    data: formData,
    processData: false,
    contentType: false,
    success: function(result){
      if (result.error != undefined) {
        $('.error-msg').html(result.error).removeClass('hidden');
      }else{
        $('#adminTable').DataTable().ajax.reload();
        $('#addBrand').modal('toggle');
        $('.error-msg').html('').addClass('hidden');
        _this[0].reset();
      }
    }
  });
});