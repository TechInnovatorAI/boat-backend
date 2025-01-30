$(document).on('click','.master-assay-approve',function(e){
	e.preventDefault();
	var _this = $(this);
	$.ajax({
		type: "get",
		url: "/master-assay/approve/"+_this.attr('data-id'),
		success: function(result){
			if (result.status==true) {
				window.location.reload();
			}
		}
	});
});

$(document).on('click','.master-assay-unapprove',function(e){
	e.preventDefault();
	var _this = $(this);
	$.ajax({
		type: "get",
		url: "/master-assay/unapprove/"+_this.attr('data-id'),
		success: function(result){
			if (result.status==true) {
				window.location.reload();
			}
		}
	});
});