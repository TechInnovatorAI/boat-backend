$(document).on('submit','#form',function(e){
  e.preventDefault();
  var _this = $(this);
  var formData = new FormData($(this)[0]);
  $.ajax({
    type: "POST",
    url: "/diagnoses-illness/manage/"+$("#diagnosesIllnessId").val(),
    data: formData,
    processData: false,
    contentType: false,
    success: function(result){
      if (result.error != undefined) {
        $('.error-msg').html(result.error).removeClass('hidden');
      } else {
        var data = result.data;
				const dataType = data?.type?.charAt(0).toUpperCase() + data?.type?.slice(1);

        $("#name").html(data.name);
        $("#type").html(dataType);
        $("#icdCode").html(data.icd_code);
        $("#icd10Code").html(data.icd10_code);
        $("#status").html(data.status ? 'Active' : 'Inactive');
        $('#editDiagnosesIllness').modal('toggle');
        $('.error-msg').html('').addClass('hidden');
      }
    }
  });
});