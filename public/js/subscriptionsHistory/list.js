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

function setType(type) {
	switch (type) {
		case 1:
			return 'GooglePlay RECOVERED';
		case 2:
			return 'GooglePlay RENEWED';
		case 3:
			return 'GooglePlay CANCELED';
		case 4:
			return 'GooglePlay PURCHASED';
		case 5:
			return 'GooglePlay ON_HOLD';
		case 6:
			return 'GooglePlay IN_GRACE_PERIOD';
		case 7:
			return 'GooglePlay RESTARTED';
		case 8:
			return 'GooglePlay PRICE_CHANGE_CONFIRMED';
		case 9:
			return 'GooglePlay DEFERRED';
		case 10:
			return 'GooglePlay PAUSED';
		case 11:
			return 'GooglePlay PAUSE_SCHEDULE_CHANGED';
		case 12:
			return 'GooglePlay REVOKED';
		case 13:
			return 'GooglePlay EXPIRED';
		case 14:
			return 'AppStore SUBSCRIBED';
		case 15:
			return 'AppStore DID_RENEW';
		case 16:
			return 'AppStore INTERACTIVE_RENEWAL';
		case 17:
			return 'AppStore DID_CHANGE_RENEWAL_STATUS';
		case 18:
			return 'AppStore DID_CHANGE_RENEWAL_PREF';
		case 19:
			return 'AppStore CANCEL';
		case 20:
			return 'AppStore EXPIRED';
		case 21:
			return 'Stripe payment_intent';
		case 22:
			return 'Stripe payment_cancel';
		default:
			return '-';
	}
} 

var val = [
  { data: 'id', name: 'id', width: 40 },
  { data: 'user_id', name: 'user_id' },
	{ data : 'type', name : 'type',orderable: true,
		render: function (data, type, column, meta) {
			return setType(column?.type);
		} 
	},
  { data: 'user_subscription_id', name: 'user_subscription_id' },
	{ data : 'original_transaction_id', name : 'original_transaction_id',orderable: true,
		render: function (data, type, column, meta) {
			return column?.original_transaction_id ? column?.original_transaction_id?.substring(0, 20) + '.....' + column?.original_transaction_id?.slice(-20) : "-";
		}
	},

  { data: 'price', name: 'price' },
  { data: 'currency', name: 'currency' },
	// { data : 'transaction_time', name : 'transaction_time',orderable: true,
	// 	render: function (data, type, column, meta) {
	// 		const time = column?.transaction_time;

	// 		return time ? setTime(time) : "-";
	// 	} 
	// },
	{ data : 'created_at', name : 'created_at',orderable: true,
		render: function (data, type, column, meta) {
      const time = Date.parse(column?.created_at);

			return time ? setTime(time) : "-";
		}
	}
];

$(function () {
  $('#adminTable').DataTable({
    "language": {
      "emptyTable": "No subscriptions history available"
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
