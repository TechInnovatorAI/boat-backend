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
    url: "/app-version/manage/"+$("#versionId").val(),
    data: formData,
    processData: false,
    contentType: false,
    success: function(result){
      if (result.error != undefined) {
        $('.error-msg').html(result.error).removeClass('hidden');
      }else{
        var data = result.data;
        $("#version").html(data.version);
        $("#type").html(data.type);
        $("#defaultVersion").html(data.default ? 'True' : 'False');
        $("#releaseNotes").html(data.release_notes);
        $('#editVersion').modal('toggle');
        $('.error-msg').html('').addClass('hidden');
      }
    }
  });
});