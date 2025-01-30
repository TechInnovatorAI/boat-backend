function setRole(role) {
	switch (role) {
		case 0:
			return 'Global Admin';
		case 1:
			return 'Admin';
		case 2:
			return 'Editor';
		case 3:
			return 'Viewer';
		default:
			return 'No role'
	}
}

const countries = document.currentScript.getAttribute('countries');

$(document).on('submit','#form',function(e){
  e.preventDefault();
  var _this = $(this);
  var formData = new FormData($(this)[0]);
  $.ajax({
    type: "POST",
    url: "/admins/manage/"+$("#adminId").val(),
    data: formData,
    processData: false,
    contentType: false,
    success: function(result){
      if (result.error != undefined) {
        $('.error-msg').html(result.error).removeClass('hidden');
      }else{
        var data = result.data;

				const countriesData = JSON.parse(countries);
				const selectedCountry = countriesData.filter((item) => item.id === data.country);
				
        $("#firstName").html(data.first_name);
        $("#lastName").html(data.last_name);
        $("#role").html(setRole(data.role));
        $("#country").html(selectedCountry ? selectedCountry[0].name : '-');
        $("#status").html(data.status ? 'Active' : 'Inactive');
        $('#editAdmin').modal('toggle');
        $('.error-msg').html('').addClass('hidden');
      }
    }
  });
});

$('#toggleShowPassword').click(function(value) {
	var x = document.getElementById("togglePasswordInput");
  if (x.type === "password") {
    x.type = "text";
  } else {
    x.type = "password";
  }
});
