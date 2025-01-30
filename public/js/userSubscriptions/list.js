$.ajaxSetup({
  headers: {
    'X-CSRF-TOKEN': $('#csrf_id').val()
  }
});

function setTime(time) {
	const secondsTime = new Date(+time);

	const monthNames = ["Jan", "Feb", "Mar", "Apr", "May", "Jun","Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
	const year = secondsTime.getFullYear();

  let currentHours = secondsTime.getHours();
  currentHours = ("0" + currentHours).slice(-2);

  let currentMinutes = secondsTime.getMinutes();
  currentMinutes = ("0" + currentMinutes).slice(-2);

  let currentSeconds = secondsTime.getSeconds();
  currentSeconds = ("0" + currentSeconds).slice(-2);

	return secondsTime.getUTCDate() + ' ' + monthNames[secondsTime.getMonth()] + ' ' + year + ' ' + currentHours + ':' + currentMinutes + ':' + currentSeconds;
} 

var val = [
  { data: 'id', name: 'id', width: 40 },
  { data: 'user_id', name: 'user_id' },
  { data: 'product_id', name: 'product_id' },
  { data : 'original_transaction_id', name : 'original_transaction_id',orderable: true,
		render: function (data, type, column, meta) {
			return column?.original_transaction_id ? column?.original_transaction_id?.substring(0, 20) + '.....' + column?.original_transaction_id?.slice(-20) : "-";
		}
	},

	// { data : 'subscription_id', name : 'subscription_id',orderable: true,
	// 	render: function (data, type, column, meta) {
	// 		return column?.subscription_id ? column?.subscription_id?.substring(0, 20) + '.....' + column?.subscription_id?.slice(-20) : "-";
	// 	}
	// },
  { data: 'device_type', name: 'device_type' },
  { data: 'auto_renew', name: 'auto_renew' },
	{ data : 'ends_at', name : 'ends_at',orderable: true,
		render: function (data, type, column, meta) {
			const time = column?.ends_at;

			return time ? setTime(time) : "-";
		} 
	},
  { data: 'status', name: 'status' },
	{ data : 'created_at', name : 'created_at',orderable: true,
		render: function (data, type, column, meta) {
      const time = Date.parse(column?.created_at);

			return time ? setTime(time) : "-";
		}
	}
];

val.push({
	data: 'action',
	orderable: false,
	searchable: false,
	render: function (data, type, column, meta) {
		return '<a href="' +column.id+'" class="btn btn-md btn-primary"><i class="fa fa-info"></i>&nbsp; View </a> ';
	}
});


$(function () {
  $('#adminTable').DataTable({
    "language": {
      "emptyTable": "No user subscriptions available"
    },
    paging: true,
    responsive: true,
    processing: true,
    "order": [[0, "desc"]],
    serverSide: true,
    ajax: 'list',
    columns: val,
  });
});
