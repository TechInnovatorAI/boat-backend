$.ajaxSetup({
  headers: {
    'X-CSRF-TOKEN': $('#csrf_id').val()
  }
});

const productApproved = document.currentScript.getAttribute('productApproved');

$("#image").change(function(){
	var input=this;

  if (input.files && input.files[0]) {
    var a=input.files[0].name;
    var reader = new FileReader();
    reader.onload = function (e) {
          var image = new Image();
          image.src = e.target.result;
          image.onload = function () {
                var height = this.height; 
                var width = this.width;
                $('#img1').prop('src', e.target.result);
          };
    }
    reader.readAsDataURL(input.files[0]);
  }
});

$('#editProductForm').on('submit',function(e){
  e.preventDefault();
  var _this = $(this);
  var formData = new FormData($(this)[0]);

  $.ajax({
    type: "POST",
    url: "/product/manage/"+$("#productId").val(),
    data: formData,
    processData: false,
    contentType: false,
    success: function(result){
      if (result.error != undefined) {
        $('.error-msg').html(result.error).removeClass('hidden');
      }else{
        var data = result.data;
        $("#productName").html(data.name);
        $("#productVersion").html(data.version);
        $("#productVersion2").html(data.version);
        $("#brand").html(data.brand.name);
        $("#company").html(data.brand.company.name);
        $("#pc").html(data.product_category.name);
        $('#editProduct').modal('toggle');
        $('.error-msg').html('').addClass('hidden');
      }
    }
  });
});

$('#productVersionForm').on('submit',function(e){
  e.preventDefault();
  var _this = $(this);
  var formData = new FormData($(this)[0]);
	
  $.ajax({
    type: "POST",
    url: "/product/storeVersion/"+$("#masterProductId").val(),
    data: formData,
    processData: false,
    contentType: false,
    success: function(result){
      // if (result.error != undefined) {
      //   $('.error-msg').html(result.error).removeClass('hidden');
      // }else{
        var status = result.status;
				if (status) {
					window.location.reload();
					// $('#addProductVersion').modal('toggle');
					// $('.error-msg').html('').addClass('hidden');
				}
      // }
    }
  });
});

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
var documentsVal = [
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
    columns: documentsVal,
  });
});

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
	formData.append('unitid',$(this).attr('data-unit-id'));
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

var KTDatatablesDataSourceAjaxServer = function () {
	var initTable1 = function () {
		let col = [
			{ data: 'positionNo', name: 'positionNo', title: 'Sort' },
			{
				data: 'master',
				title: 'Master Assay',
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
				title: 'UOM',
				orderable: false,
				searchable: false,
				render: function (data, type, column, meta) {
					let uom = '';
					if (column.item_units) {
						for (let i = 0; i < column.item_units.length; i++) {
							if (column.item_units[i].name != undefined && column.item_units[i].name != null) {
								uom += column.item_units[i].name;
								if (column.item_units.length > (i + 1)) {
									uom += "<br><br>";
								}

							}

						}
					} return uom ? uom : '--';

				}
			},
			{
				title: 'Default',
				orderable: false,
				sort: false,
				render: function (data, type, column, meta) {
					const masterAssayTable = document.getElementById("datatableDataType").className;
					const classNameExist = masterAssayTable.includes("product-approved");

					let uomCheckbox = '';
					let checked, cls = '';
					if (column.item_units) {
						for (let i = 0; i < column.item_units.length; i++) {
							checked = '';
							if (column.default_uom == column.item_units[i].pivot.unit_id) {
								checked = 'checked';
							}
							cls = '';
							if (i != 0) {
								cls = 'm-8';
							}
							uomCheckbox += '<input type="checkbox" ' + (classNameExist ? 'disabled=disabled' : '') + ' class="uom-check ' + cls + '"' + checked + ' data-id="' + column.id + '" data-unit-id="' + column.item_units[i].id + '">' + "<br><br>";
						}
					}
					return uomCheckbox;
				},
			},
			{ data: 'assay_label', name: 'assay_label', title: 'Label' },
			{ data: 'assay_time', name: 'assay_time', title: 'Time' }
		];

		for (let index = 0; index < count; index++) {
			col.push({
				title: 'Col ' + (index + 1),
				data: '',
				name: '',
				className: 'custom-padding',
				render: function (data, type, column, meta) {
					let html = '';
					let css = '';
					let value = '';
					if (column.assay_item_templates[index] != undefined) {
						let row = column.assay_item_templates[index];
						html += '<div>'
						css = '';
						if (row.visible != 1) {
							css = 'visibility:hidden;'
						}

						const filteredUoms = row.unit_value.filter(item => item.unit_id !== 0);

						for (let i = 0; i < filteredUoms.length; i++) {
							let assay_template_unit = filteredUoms[i].unit_id && filteredUoms[i].label;

							if (assay_template_unit) {
								value = filteredUoms[i].label;
								if (row?.unit_value[i]?.label?.length > 10) {
									let subStr = filteredUoms[i].label.substring(0, 10);
									value = subStr + "...";
								} else {
									value = filteredUoms[i].label;
								}

								const firstBg = row.background_color;
								const secondBg = row.background_color_second;
								const thirdBg = row.background_color_third;

								let backgroundColor = firstBg;

								if (secondBg && thirdBg) {
									backgroundColor = 'linear-gradient(to right, ' + firstBg + ' 0%, ' + firstBg + ' 33%, ' + secondBg + ' 33%, ' + secondBg + ' 66%, ' + thirdBg + ' 66%, ' + thirdBg + ' 100%)';
								}
								html += '<div class="colordiv" style="' + css + 'background:' + backgroundColor + ';color:' + row.text_color + '">';
								html += '<span>' + value + "</br></span>";
								html += '</div>'
							}
						}
						html += '<div class="description-column" style="text-align: center; font-size: 12px;">';
						html += '<span>' + (row?.description?.text ?? '') + "</br></span>";
						html += '</div>'
						html += '</div>'

					}
					return html;
				},
			});
		}

		col.push(
			{
				title: 'Actions',
				orderable: false,
				sort: false,
				render: function (data, type, column, meta) {
					var urlManage = `/assay-template/manage/` + column.id;

					return '<div style="display: flex"><a href="' + urlManage + '" class="btn btn-md icon" title="Edit">\
													<i class="fa fa-pencil"></i>\
										</a><a href="#" id="remove-product-assay" data-base="' + column.id + '" class="btn btn-md icon" title="Remove">\
						<i class="fa fa-trash"></i>\
					</a></div>';
				},
			}
		)
	
	var oTable = $('#datatableDataType').DataTable({
		responsive: true,
		rowReorder: parseInt(productApproved) ? false : {
			dataSrc: 'positionNo'
		},
		scrollY: true,
		searching: false, paging: false, info: false,
		searchDelay: 500,
		processing: false,
		serverSide: false,
		sorting: false,
		sort: false,
		"order": [[0, "desc"]],
		serverSide: true,
		columns: col,
		ajax: '/assay-templates/list/' + $("#productId").val(),
	});

	oTable.on('init.dt', function (e, diff, edit) {
		$('#trf').html(oTable.data().length);
	});

	oTable.on('row-reorder', function (e, diff, edit) {
		var result = 'Reorder started on row: ' + edit.triggerRow.data().master.name + '<br>';
		let updateData = {};

		for (var i = 0, ien = diff.length; i < ien; i++) {
			var rowData = oTable.row(diff[i].node).data();

			const rightPosition = diff[i].newPosition + 1;

			result += rowData.master.name + ' updated to be in position ' +
				rightPosition + ' (was ' + diff[i].oldData + ')<br>';

			updateData[i] = { "id": rowData.id, "itemorder": rightPosition };
		}

		$.ajax({
			url: '/assay-template/row-reorder/' + $("#productId").val(),
			method: 'POST',
			data: updateData,
			headers: { 'X-CSRF-TOKEN': $('#csrf_id').val() },
			complete: function (req) {
				console.log(result);
			}
		});
	});
	// begin first table
};
return {
	init: function () {
		initTable1();
	}
};
}();

$(document).ready(function () {
	KTDatatablesDataSourceAjaxServer.init();
});

$(document).on('click','#remove-product-assay',function(e){
	e.preventDefault();

	const baseVal = $(this).data("base");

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
			type: "GET",
			url: "/assay-template/delete/" + baseVal,
			processData: false,
			contentType: false,
			success: function(result){
				if (result.error != undefined) {
					swal("Failed!", result.error, "error");
				}else{
					swal("Saved", result.msg, "success"); 
	
					$('#datatableDataType').DataTable().ajax.reload();
				}
			}
		});
	});
});

$(document).on('click','.activated',function(e){
  e.preventDefault();
  var _this = $(this);
  $.ajax({
    type: "get",
    url: "/product/activate/"+_this.attr('data-id'),
    success: function(result){
      if (result.status==true) {
				window.location.reload();
      }
    }
  });
});

$(document).on('click','.product-approve',function(e){
  e.preventDefault();
  var _this = $(this);
  $.ajax({
    type: "get",
    url: "/product/approve/"+_this.attr('data-id'),
    success: function(result){
      if (result.status==true) {
				window.location.reload();
      }
    }
  });
});

$(document).on('click','.product-unapprove',function(e){
  e.preventDefault();
  var _this = $(this);
  $.ajax({
    type: "get",
    url: "/product/unapprove/"+_this.attr('data-id'),
    success: function(result){
      if (result.status==true) {
				window.location.reload();
      }
    }
  });
});

$('#affiliateForm').on('submit',function(e){
	$("#addAffiliateProductMessage").hide();

  e.preventDefault();
  var _this = $(this);
  var formData = new FormData($(this)[0]);
	

	let affiliateId = 0;

	for (var pair of formData.entries()) {
		if (pair[0] === 'affiliate_id') {
			affiliateId = pair[1];
		}
	}

	let alreadyExists = false;

	$("#datatableAffiliatesDocuments tbody tr td:last-child a").each(function() {
		if (affiliateId === $(this)[0].dataset.id) {
			alreadyExists = true;
		}
	});

	if (alreadyExists) {
		console.log('ALREADY EXISTS');

		$("#addAffiliateProductMessage").show();

		return;
	}
	
  $.ajax({
    type: "POST",
    url: "/product/affiliate/"+$("#productId").val(),
    data: formData,
    processData: false,
    contentType: false,
    success: function(result){
      // if (result.error != undefined) {
      //   $('.error-msg').html(result.error).removeClass('hidden');
      // }else{
        var status = result.status;
				if (status) {
					window.location.reload();
					// $('#addProductVersion').modal('toggle');
					// $('.error-msg').html('').addClass('hidden');
				}
      // }
    }
  });
});


 // Affiliate listing
 var affiliateVal = [
  { data: 'id', name: 'id' ,visible: false},
  { data: 'product_id', name: 'product_id' ,visible: false},
  { data: 'affiliate_name', name: 'affiliate_name' , visible: true, sorting: false},
  { data: 'url', name: 'url' ,visible: true, sorting: false},
  {
    data: 'name',
    orderable: false,
    searchable: false,
    render: function (data, type, column, meta) {
      if (column.url != undefined) {
				return '<a href="" data-id="'+column.affiliate_id+'" class="ml-2 del-affiliate"> <i class="fa fa-trash icon-danger"></i></a>';
      }
      return '-';
    }
  }
];

$(function () {
  $('#datatableAffiliatesDocuments').DataTable({
    "language": {
      "emptyTable": "No affiliates available"
    },
    paging: false,
    responsive: false,
    processing: false,
    searching: false, 
    info: false,
    "order": [[0, "desc"]],
    serverSide: true,
    ajax: '/product-affiliates/list/'+$("#productId").val(),
    columns: affiliateVal,
  });
});


$(document).on('click','.del-affiliate',function(e){
  let id = $(this).attr('data-id');
  var _this = $(this);
  e.preventDefault();
  swal({
  title: "Are you sure?",
  text: "Your will not be able to recover this affiliate!",
  type: "warning",
  showCancelButton: true,
  confirmButtonClass: "btn-danger",
  confirmButtonText: "Yes, delete it!",
  closeOnConfirm: false
},

function(){
  $.ajax({
    type: "get",
    url: "/product-affiliates/delete/"+id+"/"+$("#productId").val(),
    success: function(result){
      swal("Deleted!", "Your affiliate has been deleted.", "success");
      $("#datatableAffiliatesDocuments").DataTable().ajax.reload();
    },
    error: function(xhr, statusText, err) {
      swal("Failed!", err, "error");
    },
  });
});
});