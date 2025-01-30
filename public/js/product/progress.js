$(".view-progress-action").click(function () {
	const className = $(this).attr('class').split(' ');
	const productId = className[2].split('-')[3];

	const isVisible = $('.view-progress-' + productId).is(":visible");

	if (isVisible) {
		$('.view-progress-' + productId).hide();
		$('.view-progress-action-' + productId).html('<h5><b>Expand</b></h5>');
	} else {
		$('.view-progress').hide();
		$('.view-progress-' + productId).show();
		$('.view-progress-action').html('<h5><b>Expand</b></h5>');
		$('.view-progress-action-' + productId).html('<h5><b>Collapse</b></h5>');
	}
});