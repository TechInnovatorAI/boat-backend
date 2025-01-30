$('select').multiselect();
$(document).on('submit','#form',function(e){
  e.preventDefault();
  var _this = $(this);
  var formData = new FormData($(this)[0]);
  $.ajax({
    type: "POST",
    url: "/company/manage/"+$("#companyId").val(),
    data: formData,
    processData: false,
    contentType: false,
    success: function(result){
      if (result.error != undefined) {
        $('.error-msg').html(result.error).removeClass('hidden');
      }else{
        var data = result.data;
        $("#companyName").html(data.name);
        $("#address").html(data.address);
        $("#website").html('<a href="'+data.website+'" target="_blank">'+data.website.substr(0,25)+'</a>');
        $('#editCompany').modal('toggle');
        $('.error-msg').html('').addClass('hidden');
      }
    }
  });
});

var val =[
  { data : 'name', name : 'name'},
  { data : 'url', name : 'url'},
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

$(document).on('click','.company-approve',function(e){
  e.preventDefault();
  var _this = $(this);
  $.ajax({
    type: "get",
    url: "/company/approve/"+_this.attr('data-id'),
    success: function(result){
      if (result.status==true) {
        window.location.reload();
      }
    }
  });
});

$(document).on('click','.company-unapprove',function(e){
  e.preventDefault();
  var _this = $(this);
  $.ajax({
    type: "get",
    url: "/company/unapprove/"+_this.attr('data-id'),
    success: function(result){
      if (result.status==true) {
        window.location.reload();
      }
    }
  });
});