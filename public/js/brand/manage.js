$(document).on('submit','#form',function(e){
  e.preventDefault();
  var _this = $(this);
  var formData = new FormData($(this)[0]);
  $.ajax({
    type: "POST",
    url: "/brand/manage/"+$("#brandId").val(),
    data: formData,
    processData: false,
    contentType: false,
    success: function(result){
      if (result.error != undefined) {
        $('.error-msg').html(result.error).removeClass('hidden');
      }else{
        var data = result.data;
        if(data.company !=undefined){
          $("#companyName").html(data.company.name);
        }
        $("#description").html(data.description);
        $("#url").html('<a href="'+data.url+'" target="_blank">'+data.url.substr(0,25)+'</a>');
        $('#editBrand').modal('toggle');
        $('.error-msg').html('').addClass('hidden');
      }
    }
  });
});


var val =[
    { data : 'name', name : 'name'}
];
val.push({
  data: 'approval_status',
  orderable: false,
  searchable: false,
  render: function (data, type, column, meta) {
    if(column.approval_status==1){
      return 'Approved';
    }else{
      return 'Pending Approval';
    }
  }
});

$(function(){
  $('#adminTable').DataTable( {
    "language": {
      "emptyTable": "No brands available"
    },
    paging       : true,
    bLengthChange: false,
    processing : false,
    serverSide : true,
    searching: false,
    ordering: false,
    ajax       :  '',
    columns :  val
  });
});


$(document).on('click','.brand-approve',function(e){
  e.preventDefault();
  var _this = $(this);
  $.ajax({
    type: "get",
    url: "/brand/approve/"+_this.attr('data-id'),
    success: function(result){
      if (result.status==true) {
        window.location.reload();
      }
    }
  });
});


$(document).on('click','.brand-unapprove',function(e){
  e.preventDefault();
  var _this = $(this);
  $.ajax({
    type: "get",
    url: "/brand/unapprove/"+_this.attr('data-id'),
    success: function(result){
      if (result.status==true) {
        window.location.reload();
      }
    }
  });
});