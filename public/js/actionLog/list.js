$.ajaxSetup({
  headers: {
    'X-CSRF-TOKEN': $('#csrf_id').val()
  }
});

var val = [
  { data: 'id', name: 'id', width: 40 },
  { data : 'user_id', name : 'user_id',orderable: true,
    render: function (data, type, column, meta) {
      let userName = column?.user_id;

      if (column?.user) {
        const userData = column?.user;

        if (userData.first_name) {
          userName = userData.first_name;
        }

        if (userData.last_name) {
          userName = userData.last_name;
        }

        if (userData.first_name && userData.last_name) {
          userName = userData.first_name + ' ' + userData.last_name;
        }
      }
      return userName;
    }
  },
  { data : 'entityType', name : 'entityType',orderable: true,
    render: function (data, type, column, meta) {
      const word = column?.entityType || '-';

      return word.charAt(0).toUpperCase() + word.slice(1);
    }
  },
  { data : 'actionType', name : 'actionType',orderable: true,
    render: function (data, type, column, meta) {
      const word = column?.actionType || '-';

      return word.charAt(0).toUpperCase() + word.slice(1);
    }
  },
  { data: 'value', name: 'value', orderable: false },
  { data: 'details', name: 'details', orderable: false },
	{ data : 'created_at', name : 'created_at',orderable: true,
		render: function (data, type, column, meta) {
			const date = column?.created_at?.slice(0,16);

			return column?.created_at ? date?.replace('T', ' ') : "-";
		}
	}
];

$(function () {
  $('#adminTable').DataTable({
    "language": {
      "emptyTable": "No logs available"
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
