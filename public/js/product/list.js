approval = {
  data: 'approval_status', name: 'approval_status', orderable: true,
  searchable: false,
  render: function (data, type, column, meta) {
    if (column.approval_status == 1) {
      return '<span style="color: green;">Approved</span>';
    }
    else {
      return '<span style="color: orange;">In review</span>';
			// return '<a class="btn btn-md btn-primary btn-success approve" data-id="'+column.id+'"  >Approve</a>';

      // var arr = [];
      // if (column.product?.approved_by != 0) {
      //   strVale = column.product?.approved_by;
			// 	if (strVale) {
			// 		var strings = strVale.split(",");
			// 		for (var i = 0; i < strVale.length; i++)
			// 			arr.push(+ strings[i]);
			// 	}

      //   if (arr && arr.indexOf('table-responsive,') == -1) {
      //     if (arr && arr[0] == user_id) {
      //       return '<span style="">Pending</span>';
      //     }
      //     else {
      //       return '<a class="btn btn-md btn-primary btn-success approve" data-id="'+column.product?.id+'"  >Approve</a>';
      //     }
      //   }
      //   else {
      //     return '<a class="btn btn-md btn-primary btn-success approve" data-id="'+column.product?.id+'"  >Approve</a>';
      //   }
      // }
      // else {
      //   return '<a class="btn btn-md btn-primary btn-success approve" data-id="'+column.product?.id+'"  >Approve</a>';
      // }
    }
  },
};

var val = [
  { data: 'id', name: 'id' , width: 40 },
  { data: 'name', name: 'name', width: 200   },
  { data: 'version', name: 'version', width: 200   },
  {
    data: 'brand_name',
    name: 'brand_name',
    orderable: true,
    searchable: false,
    render: function (data, type, column, meta) {
      if (column.brand_name != undefined) {
          return column.brand_name;
      }
      return '-';

    }
  },
  { data: 'dataSource', name: 'dataSource', orderable: true, width: 150 },
  {
    name: 'product_category_name',
    orderable: true,
    searchable: false,
    render: function (data, type, column, meta) {
      if (column.product_category_name != undefined) {
        return column.product_category_name;
    }
    return '-';

    }
  }
];

val.push(approval);
val.push({
  data: 'action',
  orderable: false,
  searchable: false,
  render: function (data, type, column, meta) {
    return '<a href="/product/manage/'+column.id+'" class="btn btn-md btn-primary"> <i class="fa fa-gear"></i>&nbsp; Manage</a>';
  }
});

$(function () {
  $('#adminTable').DataTable({
    "language": {
      "emptyTable": "No product available, To add a product click <a data-toggle='modal' href='' data-target='#addProduct'>here</a>"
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

$(document).on('submit','#form',function(e){
  e.preventDefault();
  var _this = $(this);
  var formData = new FormData($(this)[0]);
  $.ajax({
    type: "POST",
    url: "/product/store",
    data: formData,
    processData: false,
    contentType: false,
    success: function(result){
      if (result.error != undefined) {
        $('.error-msg').html(result.error).removeClass('hidden');
      }else{
        $('#adminTable').DataTable().ajax.reload();
        $('#addProduct').modal('toggle');
        $('.error-msg').html('').addClass('hidden');
        _this[0].reset();
      }
    }
  });
});