$('#cmn-toggle-1').click(function() {
	const formData = {
		appStatus: (Number(this.checked))
	}

	$.ajax({
    type: "POST",
    data: formData,
    url: "/app-status" + '?_token=' + $('meta[name="csrf-token"]').attr('content'),
    success: function(result) {
			$('#appCurrentStatus').html(result.value === "1" ? 'Active' : 'In maintenance mode')
    }
  });
});

$('#maintenanceModeUnlock').click(function() {
	$(this).hide();
	$('#maintenanceModeLock').show();
	$('#maintenanceModeSave').show();

	$("#maintenanceModeTitle").removeAttr('disabled');
	$("#maintenanceModeDescription").removeAttr('disabled');
});

$('#maintenanceModeLock').click(function() {
	const titleInitVal = $('#hidden-maintenance-mode-title').val();
	const descriptionInitVal = $('#hidden-maintenance-mode-description').val();
	
	$(this).hide();
	$('#maintenanceModeSave').hide();
	$('#maintenanceModeUnlock').show();

	$("#maintenanceModeTitle").attr('disabled', 'disabled').val(titleInitVal);
	$("#maintenanceModeDescription").attr('disabled', 'disabled').val(descriptionInitVal);
});

$('#maintenanceModeSave').click(function() {
	$(this).hide();
	$('#maintenanceModeLock').hide();
	$('#maintenanceModeUnlock').show();

	$("#maintenanceModeTitle").attr('disabled', 'disabled');
	$("#maintenanceModeDescription").attr('disabled', 'disabled');

	const formData = {
		maintenanceModeTitle: $("#maintenanceModeTitle").val(),
		maintenanceModeDescription: $("#maintenanceModeDescription").val()
	}

	$.ajax({
    type: "POST",
    data: formData,
    url: "/maintenance-mode" + '?_token=' + $('meta[name="csrf-token"]').attr('content'),
    success: function(result) {
			$('#maintenanceModeTitle').html(result?.title?.value)
			$('#maintenanceModeDescription').html(result?.description?.value)
    }
  });
});