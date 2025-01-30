$(document).on('click','.language-text-approve',function(e){
	e.preventDefault();
	var _this = $(this);
	$.ajax({
		type: "get",
		url: "/language-text/approve/"+_this.attr('data-id'),
		success: function(result){
			if (result.status==true) {
				window.location.reload();
			}
		}
	});
});

$(document).on('click','.language-text-unapprove',function(e){
	e.preventDefault();
	var _this = $(this);
	$.ajax({
		type: "get",
		url: "/language-text/unapprove/"+_this.attr('data-id'),
		success: function(result){
			if (result.status==true) {
				window.location.reload();
			}
		}
	});
});