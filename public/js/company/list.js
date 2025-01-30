$.ajaxPrefilter(function (options, originalOptions, jqXHR) { options.async = true; });
$.ajaxSetup({
  headers: {
    'X-CSRF-TOKEN': $('#csrf_id').val()
  }
});

var val = [
  { data: 'id', name: 'id', width: 40 },
  { data: 'name', name: 'name', width: 200 },
  { data: 'website', name: 'website', orderable: false },
  { data: 'address', name: 'address', orderable: false }
];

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

val.push(approval);

val.push({
  data: 'action',
  orderable: false,
  searchable: false,
  render: function (data, type, column, meta) {
    return '<a href="/company/manage/'+column.id+'" class="btn btn-md btn-primary"> <i class="fa fa-gear"></i>&nbsp; Manage</a>';
  }
});

$(function () {
  $('#adminTable').DataTable({
    "language": {
      "emptyTable": "No companies available, To add a new company click <a data-toggle='modal' data-target='#addCompany'>here</a>"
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
    url: "/company/store",
    data: formData,
    processData: false,
    contentType: false,
    success: function(result){
      if (result.error != undefined) {
        $('.error-msg').html(result.error).removeClass('hidden');
      }else{
        $('#adminTable').DataTable().ajax.reload();
        $('#addCompany').modal('toggle');
        $('.error-msg').html('').addClass('hidden');
        _this[0].reset();
      }
    }
  });
});

$('select').multiselect();

$(document).on('click','.approve',function(e){
  e.preventDefault();
  var _this = $(this);
  $.ajax({
    type: "get",
    url: "/company/approve/"+_this.attr('data-id'),
    success: function(result){
      if (result.status==true) {
        $('#adminTable').DataTable().ajax.reload(null, false);
      }
    }
  });
});
