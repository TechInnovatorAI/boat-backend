$.ajaxSetup({
  headers: {
    'X-CSRF-TOKEN': $('#csrf_id').val()
  }
});
var val = [
  { data: 'id', name: 'id', width: 40 },
  { data: 'name', name: 'name', width: 200 },
  { data: 'short_name', name: 'short_name' },
  { data: 'status', name: 'status',
		render: function (data, type, column, meta) {
			return column.status ? '<span style="color: green;">Approved</span>' : '<span style="color: orange;">In review</span>';
		}
 },
];

approval={ data : 'status', name : 'status', width: 100, orderable: true,
  searchable: false,
  render: function (data, type, column, meta) {
    return column.status == 1 ? 
    '<a href="#" data-id="'+column.id+'" class="language-unapprove btn btn-md btn-primary btn-danger m-1">Unapprove</a>'
    : 
    '<a href="#" data-id="'+column.id+'" class="language-approve btn btn-md btn-primary btn-success m-1">Approve</a>'
  },
};

val.push(approval);

$(function () {
  $('#adminTable').DataTable({
    "language": {
      "emptyTable": "No languages available"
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


$(document).on('click','.language-approve',function(e){
  e.preventDefault();
  var _this = $(this);
  $.ajax({
    type: "get",
    url: "/language/approve/"+_this.attr('data-id'),
    success: function(result){
      console.log(result);
      if (result.status==true) {
        window.location.reload();
      }
    }
  });
});


$(document).on('click','.language-unapprove',function(e){
  e.preventDefault();
  var _this = $(this);
  $.ajax({
    type: "get",
    url: "/language/unapprove/"+_this.attr('data-id'),
    success: function(result){
      console.log(result);
      if (result.status==true) {
        window.location.reload();
      }
    }
  });
});
