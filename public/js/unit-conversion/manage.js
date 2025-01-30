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
    url: "/unit-conversions/manage/"+$("#unitConversionId").val(),
    data: formData,
    processData: false,
    contentType: false,
    success: function(result){
      if (result.error != undefined) {
        $('.error-msg').html(result.error).removeClass('hidden');
      }else{
        var data = result.data;
        $("#unitNameFrom").html(data.unit_name_from);
        $("#unitNameTo").html(data.unit_name_to);
        $("#conversionFactor").html(data.conversion_factor);
        $('#editUnitConversion').modal('toggle');
        $('.error-msg').html('').addClass('hidden');
      }
    }
  });
});

var KTDatatablesDataSourceAjaxServer = function() {
	var initTable1 = function() {
		// begin first table
    var oTable = $('#datatableDataType').DataTable({
			responsive: true,
			rowReorder: {
				dataSrc: 'id',
			},
      searching: false, paging: false, info: false,
			searchDelay: 500,
			processing: false,
			serverSide: false,
      sorting:false,
      sort:false,
      "order": [[0, "desc"]],
      serverSide: true,
      ajax: '/assay-templates/list/'+$("#productId").val(),
      columns: [
        { data: 'id', name: 'id'},
        {
          data: 'master',
          orderable: false,
          searchable: false,
          render: function (data, type, column, meta) {
            if (column.master != undefined) {
                return column.master.name
            }
            return '-';
          }
        },
        {
          data: 'uom',
          orderable: false,
          searchable: false,
          render: function (data, type, column, meta) {
            let uom = '';
            if (column.item_units) {
              for (let i = 0; i < column.item_units.length; i++) {
                if (column.item_units[i].name != undefined && column.item_units[i].name != null) {
                  uom += column.item_units[i].name + "<br>"; 
                }
                
              }
            }      return uom ? uom : '--';
      
          }
        },
        {data: 'product_id',name:'2',responsivePriority: 3},
        {data: 'product_id',name:'1', responsivePriority: -1},
      ],
      columnDefs: [
        { orderable: true, className: 'reorder', targets: 0 },
        {
          targets: -1,
          title: '',
          orderable: false,
          sort:false,
          render: function(data, type, column, meta) {
            var url = `/assay-template/manage/`+column.id;
            return '<a href="'+url+'" class="btn btn-md" title="Edit">\
                          <i class="fa fa-pencil"></i>\
                    </a>';
          },
        },
        {
          targets: 3,
          title: 'Default',
          orderable: false,
          sort:false,
          render: function(data, type, column, meta) {
            let checked = '';
            if (column.default_uom==1) {
              checked = 'checked';
            }
            return '<input type="checkbox"  class="uom-check" ' +checked+' data-id="'+column.id+'">';
          },
        },
      ],
		});
		oTable.on('init.dt', function ( e, diff, edit ) {
			$('#trf').html(oTable.data().length);
		});

		oTable.on( 'row-reorder', function ( e, diff, edit ) {
			var result = 'Reorder started on row: '+edit.triggerRow.data()[1]+'<br>';
			let updateData = {};
			for ( var i=0, ien=diff.length ; i<ien ; i++ ) {
				var rowData = oTable.row( diff[i].node ).data();
				updateData[i] = {"id":rowData.id,"itemorder":diff[i].newData};
				result += rowData[1]+' updated to be in position '+
					diff[i].newData+' (was '+diff[i].oldData+')<br>';
			}
			$.ajax({
				url: '/assay-template/row-reorder/'+$("#productId").val(),
				method : 'POST',
				data: updateData,
				headers: {'X-CSRF-TOKEN': $('#csrf_id').val()},
				complete: function(req){
				}
			});
		});
	};
	return {
		init: function() {
			initTable1();
		}
	};
}();

$(document).ready(function() {
	KTDatatablesDataSourceAjaxServer.init();
} );

$(document).on('click','.del',function(e){
  let id = $(this).attr('data-id');
  var _this = $(this);
  e.preventDefault();
  swal({
  title: "Are you sure?",
  text: "Your will not be able to recover this document file!",
  type: "warning",
  showCancelButton: true,
  confirmButtonClass: "btn-danger",
  confirmButtonText: "Yes, delete it!",
  closeOnConfirm: false
},
function(){
  $.ajax({
    type: "get",
    url: "/document/delete/"+id+"/"+$("#productId").val(),
    success: function(result){
      swal("Deleted!", "Your document has been deleted.", "success");
      $("#datatableDocuments").DataTable().ajax.reload();
    },
    error: function(xhr, statusText, err) {
      swal("Failed!", err, "error");
    },
  });
});
});

$(document).ready(function(){
var bar = $('.bar');
var percent = $('.percent');
var status = $('#status');
$('#documentUploadForm').on('submit',function(e){
  e.preventDefault();
  var _this = $(this);
  var formData = new FormData($(this)[0]);
   $.ajax({
    type: "POST",
    url: "/document/store/"+$("#productId").val(),
    data: formData,
    processData: false,
    contentType: false,
    beforeSend: function() {
      $(".progress").removeClass('hidden');
      status.empty();
      var percentVal = '0%';
      bar.width(percentVal);
      percent.html(percentVal);
    },
    uploadProgress: function(event, position, total, percentComplete) {
      var percentVal = percentComplete + '%';
      bar.width(percentVal);
      percent.html(percentVal);
    },
    xhr: function() {
      var xhr = new window.XMLHttpRequest();
      // Upload progress
      xhr.upload.addEventListener("progress", function(evt){
          if (evt.lengthComputable) {
              var percentComplete = evt.loaded / evt.total;
              //Do something with upload progress
              var percentVal = percentComplete + '%';
                  bar.width(Math.round(percentComplete * 100) + "%");
                  percent.html(Math.round(percentComplete * 100) + "%");
          }
     }, true);
     return xhr;
  },
    success: function(data, statusText, xhr) {
      var percentVal = '100%';
      bar.width(percentVal);
      percent.html(percentVal);
      $("#uploadModel").modal('hide');
      $("#datatableDocuments").DataTable().ajax.reload();
    },
    error: function(xhr, statusText, err) {
      status.html(err || statusText);
    }
   })
});
});

 // Documents listing
var val = [
  { data: 'id', name: 'id' ,visible: false},
  {
    data: 'name',
    orderable: false,
    searchable: false,
    render: function (data, type, column, meta) {
      if (column.name != undefined) {
          return '<a href="#" class="download" data-id="'+column.id+'">'+column.name+'</a> <a href="" data-id="'+column.id+'" class="ml-2 del">\
                    <i class="fa fa-trash icon-danger"></i>\
                  </a>';
      }
      return '-';
    }
  }
];
$(function () {
  $('#datatableDocuments').DataTable({
    "language": {
      "emptyTable": "No documents available"
    },
    paging: false,
    responsive: false,
    processing: false,
    searching: false, 
    info: false,
    "order": [[0, "desc"]],
    serverSide: true,
    ajax: '/documents/list/'+$("#productId").val(),
    columns: val,
  });
});
$(document).ready(function(){
  $('#formDataType').on('submit',function(e){
    e.preventDefault();
    var _this = $(this);
    var formData = new FormData($(this)[0]);
     $.ajax({
      type: "POST",
      url: "/assay-template/store/"+$("#productId").val(),
      data: formData,
      processData: false,
      contentType: false,
      success: function(data, statusText, xhr) {
        $("#addDataType").modal('hide');
        $("#datatableDataType").DataTable().ajax.reload();
        _this[0].reset();
        $('.div-uom').html('');  
      }
     })
  });
    $(document).on('change', '.uom-check', function(e) {
    e.preventDefault();
    let id = $(this).attr('data-id');
    var formData = new FormData();
    formData.append('id',id);
     $.ajax({
      type: "POST",
      url: "/assay-template/check",
      data: formData,
      processData: false,
      contentType: false,
      headers: {'X-CSRF-TOKEN': $('#csrf_id').val()},
      success: function(data, statusText, xhr) {
        $("#addDataType").modal('hide');
        $("#datatableDataType").DataTable().ajax.reload();
      }
     })
  });
  $(document).on('click', '.download', function(e) {
    e.preventDefault();
    let id = $(this).attr('data-id');
     $.ajax({
      type: "get",
      url: "/document/download/"+id,
      success: function(data, statusText, xhr) {
        window.location.href = "/document/download/"+id;
      },
      error: function(data, statusText, err, xhr) {
        swal("Not Found!", data.responseJSON.msg, "error");        
      },
     })
  });
  $(document).on('click','.add-uom',function(){
    if ($('.div-uom').find($('select')).length < 4) {
      $('.div-uom').append($('.uom').html());  
    }
    })
  });


$(document).on('click','.unit-conversion-approve',function(e){
  e.preventDefault();
  var _this = $(this);
  $.ajax({
    type: "get",
    url: "/unit-conversions/approve/"+_this.attr('data-id'),
    success: function(result){
      if (result.status==true) {
        window.location.reload();
      }
    }
  });
});

$(document).on('click','.unit-conversion-unapprove',function(e){
  e.preventDefault();
  var _this = $(this);
  $.ajax({
    type: "get",
    url: "/unit-conversions/unapprove/"+_this.attr('data-id'),
    success: function(result){
      if (result.status==true) {
        window.location.reload();
      }
    }
  });
});