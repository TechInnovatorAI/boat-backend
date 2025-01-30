var val =[
  { data : 'id', name : 'id',orderable: true},
  { data : 'first_name', name : 'first_name',orderable: true},
  { data : 'last_name', name : 'last_name',orderable: true},
  { data : 'email', name : 'email',orderable: true},
	{ data : 'get_country.name', name : 'country',orderable: true,
		render: function (data, type, column, meta) {
			return column.get_country == null ? '-' : column.get_country.name;
		}
	},
	{ data: 'role',
		name:'role',
		orderable: true,
		searchable: false,
		render: function (data, type, column, meta) {
			return setRole(column.role);
		}
	},
	{ data: 'status',
		name:'status',
		orderable: true,
		searchable: false,
		render: function (data, type, column, meta) {
			return column.status ? 'Active' : 'Inactive';
		}
	},
];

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
const userRoleType = document.currentScript.getAttribute('userRoleType');

val.push({
  data: 'action',
  orderable: false,
  searchable: false,
  render: function (data, type, column, meta) {
    return userRoleType == 0 ? '<a href="/admins/manage/'+column.id+'" class="btn btn-md btn-primary"> <i class="fa fa-gear"></i>&nbsp; Manage</a>' : 'No permission';
  }
});

$(function(){
  $('#adminTable').DataTable( {
    "language": {
      "emptyTable": "No admins available."
    },
    paging       : true,
    processing : true,
    serverSide : true,
    "order"    : [[ 0, "desc" ]],
    ajax       :  '',
    columns :  val
  });
});

$(document).on('submit','#form',function(e){
  e.preventDefault();
  var _this = $(this);
  var formData = new FormData($(this)[0]);
  $.ajax({
    type: "POST",
    url: "/admins/store",
    data: formData,
    processData: false,
    contentType: false,
    success: function(result){
      if (result.error != undefined) {
        $('.error-msg').html(result.error).removeClass('hidden');
      }else{
        $('#adminTable').DataTable().ajax.reload();
        $('#addAdmin').modal('toggle');
        $('.error-msg').html('').addClass('hidden');
        _this[0].reset();
      }
    }
  });
});