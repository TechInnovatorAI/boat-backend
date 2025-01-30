$.ajaxPrefilter(function (options, originalOptions, jqXHR) { options.async = true; });
$.ajaxSetup({
  headers: {
    'X-CSRF-TOKEN': $('#csrf_id').val()
  }
});

var val = [
  { data: 'id', name: 'id', width: 40 },
  { data: 'name', name: 'name', width: 200 },
  { data: 'countries', name: 'countries', orderable: false },
];

approval={ data : 'approval_status', name : 'approval_status', width: 100, orderable: true,
  searchable: false,
  render: function (data, type, column, meta) {
    if (column.approval_status == 1){
      return '<span style="color: green;">Approved</span>';
    } else {
      return '<span style="color: orange;">In review</span>';
    }
  },
};

val.push(approval);

val.push({
  data: 'action',
  orderable: false,
  searchable: false,
  render: function (data, type, column, meta) {
    return '<a href="/affiliate/manage/'+column.id+'" class="btn btn-md btn-primary"> <i class="fa fa-gear"></i>&nbsp; Manage</a>';
  }
});

$(function () {
  $('#adminTable').DataTable({
    "language": {
      "emptyTable": "No affiliates available, To add a new affiliate click <a data-toggle='modal' data-target='#addAffiliate'>here</a>"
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
    url: "/affiliate/store",
    data: formData,
    processData: false,
    contentType: false,
    success: function(result){
      if (result.error != undefined) {
        $('.error-msg').html(result.error).removeClass('hidden');
      }else{
        $('#adminTable').DataTable().ajax.reload();
        $('#addAffiliate').modal('toggle');
        $('.error-msg').html('').addClass('hidden');
        _this[0].reset();
      }
    }
  });
});

$(document).on('click','.approve',function(e){
  e.preventDefault();
  var _this = $(this);
  $.ajax({
    type: "get",
    url: "/affiliate/approve/"+_this.attr('data-id'),
    success: function(result){
      if (result.status==true) {
        $('#adminTable').DataTable().ajax.reload(null, false);
      }
    }
  });
});
