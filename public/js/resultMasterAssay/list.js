var val = [
	{ data : 'id', name : 'id'},
	{ data : 'result.id', name : 'id'},
	{ data: 'user', name: 'user', orderable: false, 
		render: function (data, type, column, meta) {
			return column?.result?.user?.first_name + ' ' + column?.result?.user?.last_name;
		}
	},
	{ data : 'result.date', name : 'updated_at'},
	{ data : 'result.product.brand.name' , name : 'brand', orderable: false},
	{ data : 'result.product.name' , name : 'product_id', orderable: false},
	{ data : 'master_assay.name' , name : 'master_assay_id'},
	{ data : 'value' , name : 'value'},
	{ data : 'uom.name' , name : 'uom_id', orderable: false}
];

$(function(){
  $('#adminTable').DataTable( {
    "language": {
      "emptyTable": "No results available"
    },
    paging       : true,
    processing : true,
    serverSide : true,
    "order"    : [[ 1, "desc" ]],
    ajax       :  'list',
    columns :  val
  });
 
$(document).ready(function() {

    $('#date_filter').daterangepicker({
      opens: 'right',
      ranges: {
        Today: [moment(), moment()],
        Yesterday: [moment().subtract(1, "days"), moment().subtract(1, "days")],
        "Last 7 Days": [moment().subtract(6, "days"), moment()],
        "Last 30 Days": [moment().subtract(29, "days"), moment()],
        "This Month": [moment().startOf("month"), moment().endOf("month")],
        "Last Month": [moment().subtract(1, "month").startOf("month"), moment().subtract(1, "month").endOf("month")]
      },
      locale: {
         format: 'MM/DD/YYYY'
       },
    }, function(start, end, label) {
    });
    var table = $('#adminTable').DataTable();
    // Refilter the table
    $('#search').on('keyup', function () {
      table.columns(4).search( this.value ).draw();
    });
    $('#filter_by_master_assay').on('change', function () {
      table.columns(5).search( this.value ).draw();
    });
    $('#filter_by_user').on('change', function () {
      table.columns(0).search( this.value ).draw();
    });
    $('#date_filter').on('change', function() {
      table.columns(2).search( this.value ).draw();
    });
});
});