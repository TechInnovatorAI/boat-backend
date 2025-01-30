$.ajaxPrefilter(function (options, originalOptions, jqXHR) { options.async = true; });
$.ajaxSetup({
  headers: {
    'X-CSRF-TOKEN': $('#csrf_id').val()
  }
});

const longType = (type) => {
	switch (type) {
		case 'terms':
			return 'Terms & Conditions';
			break;
		case 'privacy':
			return 'Privacy Policy'
			break;
		case 'marketing':
			return 'Marketing'
			break;
	}
}

var val = [
  { data: 'id', name: 'id', width: 40 },
	{ data: 'text', name: 'text', width: 400, orderable: true, 
		render: function (data, type, column, meta) {
      var cleanText = column?.text?.replace(/<\/?[^>]+(>|$)/g, "");

      return cleanText ? (cleanText.length < 50 ? cleanText : cleanText.substr(0, 50) + '...') : '';
		}
	},
  { data: 'type', name: 'type', orderable: true, 
    render: function (data, type, column, meta) {
      return longType(column.type);
    }
  },

  { data: 'version', name: 'version' },
  { data: 'name', name: 'name', orderable: true },
	{ data: 'approval_status', name: 'approval_status', orderable: true, 
		render: function (data, type, column, meta) {
			return column.is_released ? 'Released' : column.approval_status ? 'Approved' : 'Draft';
		}
	},
	{ data: 'approved_by', name: 'approved_by', orderable: true, 
		render: function (data, type, column, meta) {
			if (column.first_name || column.last_name) {
				return column.first_name && column.last_name ? column.first_name + ' ' + column.last_name : column.first_name || '';
			}

			return '-';
		}
	},
];

val.push({
  data: 'action',
  orderable: false,
  searchable: false,
  render: function (data, type, column, meta) {
		if (column.is_released) {
			return '<a href="/consent/view/'+column.id+'" class="btn btn-md btn-primary m-1">View</a>';
		}
    
    return '<a href="/consent/view/'+column.id+'" class="btn btn-md btn-primary m-1">View</a>' + (
			column.approval_status ? 
				'<a href="/consent/release/'+column.id+'" class="btn btn-md btn-primary btn-success m-1">Release</a>' : 
				'<a href="/consent/approve/'+column.id+'" class="btn btn-md btn-primary btn-success m-1">Approve</a>'
		);
  }
});

$(function () {
  $('#adminTable').DataTable({
    "language": {
      "emptyTable": "No consents available, To add a new consent click <a href='/consent/store'>here</a>"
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

$(document).on('submit','#form',function(e){
  e.preventDefault();
  var _this = $(this);
  var formData = new FormData($(this)[0]);
  $.ajax({
    type: "POST",
    url: "/consent/store",
    data: formData,
    processData: false,
    contentType: false,
    success: function(result){
      if (result.error != undefined) {
        $('.error-msg').html(result.error).removeClass('hidden');
      } else {
				document.location.href="list";
        $('.error-msg').html('').addClass('hidden');
      }
    }
  });
});