const shortType = (type) => {
	switch (type) {
		case 'terms-conditions':
			return 'terms';
			break;
		case 'privacy-policy':
			return 'privacy'
			break;
		case 'marketing':
			return 'marketing'
			break;
	}
}

$(document).on('submit','#form',function(e){
  e.preventDefault();
  var _this = $(this);
  var formData = new FormData($(this)[0]);

  var currentConsentId = $("#consentId").val();

	$.ajax({
    type: "POST",
    url: "/consent/update/"+ currentConsentId,
    data: formData,
    processData: false,
    contentType: false,
    success: function(result){
      if (result.error != undefined) {
        $('.error-msg').html(result.error).removeClass('hidden');
      }else{
				document.location.href="/consent/view/" + currentConsentId;
        $('.error-msg').html('').addClass('hidden');
      }
    }
  });
});
