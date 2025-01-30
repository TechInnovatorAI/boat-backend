$(document).on('submit','#form',function(e){
  e.preventDefault();
  var _this = $(this);
  var formData = new FormData($(this)[0]);
  $.ajax({
    type: "POST",
    url: "/product-category/manage/"+$("#pcId").val(),
    data: formData,
    processData: false,
    contentType: false,
    success: function(result){
      if (result.error != undefined) {
        $('.error-msg').html(result.error).removeClass('hidden');
      }else{
        var data = result.data;
        $("#name").html(data.name);
        $("#description").html(data.description);
        $('#editpc').modal('toggle');
        $('.error-msg').html('').addClass('hidden');
      }
    }
  });
});


var val =[
  { data : 'name', name : 'name'}
];
val.push({
  data: 'brand',
  render: function (data, type, column, meta) {
    if(column.brand !=undefined){
      return column.brand.name;
    }
    return '-';
  }
});
val.push({
    data: 'company',
    render: function (data, type, column, meta) {
      if(column.company !=undefined){
        return column.company.name;
      }
      return '-';
   }
});
val.push({ data : 'dataSource', name : 'dataSource'});

$(function(){
  $('#adminTable').DataTable( {
    "language": {
      "emptyTable": "No products available"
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

$(document).on('click','.product-category-approve',function(e){
  e.preventDefault();
  var _this = $(this);
  $.ajax({
    type: "get",
    url: "/product-category/approve/"+_this.attr('data-id'),
    success: function(result){
      if (result.status==true) {
        window.location.reload();
      }
    }
  });
});

$(document).on('click','.product-category-unapprove',function(e){
  e.preventDefault();
  var _this = $(this);
  $.ajax({
    type: "get",
    url: "/product-category/unapprove/"+_this.attr('data-id'),
    success: function(result){
      if (result.status==true) {
        window.location.reload();
      }
    }
  });
});