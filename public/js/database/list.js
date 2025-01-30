$(".database-table").click(function () {
	$('.database-table-result tbody').html('');
	$('.database-table-result thead').hide();

	$('.database-table-count').html('');
	$('.database-table-count').hide();

	const tableId = $(this).prop('id');
	const words = tableId.split('-');
	const resultId = words[0] + '-' + 'result-' + words[1];
	const countId = words[0] + '-' + 'count-' + words[1];

	const formData = {
		table_name: words[1],
	}
	
	$.ajax({
    type: "post",
    url: "/database-tables" +'?_token=' + $('meta[name="csrf-token"]').attr('content'),
    data: JSON.stringify(formData),
    processData: false,
		contentType: 'application/json',
    success: function(result){
      if (result.error != undefined) {
        $('.error-msg').html(result.error).removeClass('hidden');
      } else {
        const data = result.tableData;
				const count = result.tableCount[0];

				data.forEach(element => {
					let text = '<tr>';
					text += '<td>' + element.Field + '</td>';
					text += '<td>' + element.Type + '</td>';
					text += '<td>' + element.Null + '</td>';
					text += '<td>' + element.Default + '</td>';
					text += '<td>' + element.Key + '</td>';
					text += '<td>' + element.Extra + '</td>';
					text += '</tr>'


					$('#' + countId).show();
					$('#' + countId).html(count['COUNT(*)'] + ' records');

					$('#' + resultId + ' thead').show();
					$('#' + resultId + ' tbody').append(text);
				});
        $('.error-msg').html('').addClass('hidden');
      }
    }
  });
});


