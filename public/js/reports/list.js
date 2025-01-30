let data = {
	labels: ['Aug 20', 'Dec 20', 'Jul 21', 'Sep 21', 'Mar 22', 'Oct 22'],
	datasets: [{
			label: 'units',
			data: [12, 19, 3, 5, 2, 3],
			backgroundColor: [
					'rgba(255, 99, 132, 0.2)',
					'rgba(54, 162, 235, 0.2)',
					'rgba(255, 206, 86, 0.2)',
					'rgba(75, 192, 192, 0.2)',
					'rgba(153, 102, 255, 0.2)',
					'rgba(255, 159, 64, 0.2)'
			],
			borderColor: [
					'rgba(255, 99, 132, 1)',
					'rgba(54, 162, 235, 1)',
					'rgba(255, 206, 86, 1)',
					'rgba(75, 192, 192, 1)',
					'rgba(153, 102, 255, 1)',
					'rgba(255, 159, 64, 1)'
			],
			borderWidth: 1
	}]
};

const options = {};

let beData = [];

const monthNames = ["Jan", "Feb", "Mar", "Apr", "May", "Jun","Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];

function setData(resultData) {
	const uoms = [];

	resultData.forEach(elem => {
		const element = elem[0].values;

		element.forEach(elem2 => {
			uoms.push(elem2.uom);
		});
	});

	const finalMap = [...new Map(uoms.map(item => [item['id'], item])).values()];

	$('#selectedUom').html('');

	$('#selectedUom')
		.append($("<option></option>")
		.text("Choose unit of measure")); 
	
	finalMap.forEach(element => {
		$('#selectedUom')
			.append($("<option></option>")
			.attr("value", element.id)
			.text(element.name)); 
	});
}

function getChart() {
	$('.graph-container').hide();

	let chartStatus = Chart.getChart("myChart"); // <canvas> id
	let chartLineStatus = Chart.getChart("myChart2"); // <canvas> id
	let chartBubbleStatus = Chart.getChart("myChart3"); // <canvas> id

	if (chartStatus != undefined) {
		chartStatus.destroy();
		chartLineStatus.destroy();
		chartBubbleStatus.destroy();
	}

	const formData = {
		user: $("#selectUser").val(),
		assay: $("#selectAssay").val(),
	}

	$.ajax({
    type: "post",
    url: "/reports" +'?_token=' + $('meta[name="csrf-token"]').attr('content'),
    data: JSON.stringify(formData),
    processData: false,
		contentType: 'application/json',
    success: function(result) {
			if (result.length === 0) {
        $('.report-error-msg').show();
        $('.graph-container').hide();
        $('.select-uom-container').hide();
			} else {
				beData = result;
				setData(result);
				$('.report-error-msg').hide();
				$('.select-uom-container').show();
			}
    }
  });
}

$("#selectUser").change(function () {
	getChart();
});

$("#selectAssay").change(function () {
	getChart();
});

$("#selectedUom").change(function () {
	$('.graph-container').show();

	let chartStatus = Chart.getChart("myChart"); // <canvas> id
	let chartLineStatus = Chart.getChart("myChart2"); // <canvas> id
	let chartBubbleStatus = Chart.getChart("myChart3"); // <canvas> id

	if (chartStatus != undefined) {
		chartStatus.destroy();
		chartLineStatus.destroy();
		chartBubbleStatus.destroy();
	}

	const selectedUomVal = $("#selectedUom").val();
	const selectedUomText = $("#selectedUom option:selected").text();

	const labels = [];
	const values = [];

	beData.forEach(element => {
		const date = new Date(element[0].created_at);
		const year = date.getFullYear();
		const dateName = date.getUTCDate() + ' ' + monthNames[date.getMonth()] + ' \'' + year % 100 + ' ' + date.getHours() + ':' + date.getMinutes();

		labels.push(dateName);

		const elemValues = element[0].values;
		let valuePresent = true;

		elemValues.forEach(elemValuesItem => {
			if (elemValuesItem.uom_id == selectedUomVal) {
				values.push(elemValuesItem.value);
				valuePresent = false;
			}
		});

		if (valuePresent) {
			values.push('');
		}
	});


	data.datasets[0].label = selectedUomText;
	data.labels = labels;
	data.datasets[0].data = values;

	const ctx = $('#myChart');
	const ctx2 = $('#myChart2');
	const ctx3 = $('#myChart3');

	new Chart(ctx, {
		type: 'bar',
		data: data,
		options: options
	});
	
	new Chart(ctx2, {
		type: 'line',
		data: data,
		options: options
	});
	
	new Chart(ctx3, {
		type: 'bubble',
		data: data,
		options: options
	});
});


