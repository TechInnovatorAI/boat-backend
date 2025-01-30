function capitalizeFirstLetter(string) {
  return string.charAt(0).toUpperCase() + string.slice(1);
}
$.ajaxSetup({
  headers: {
    'X-CSRF-TOKEN': $('#csrf_id').val()
  }
});
var val = [
  { data: 'title', name: 'title', width: 'auto',
   render: function (title, type, column, meta) {
    return capitalizeFirstLetter(title.replace(/\.[^/.]+$/, ""));
  },
  },
  { data: 'folder', name: 'folder'}, 
  { data: 'tag', name: 'tag'}, 
  { data: 'id', name: 'id', orderable: false,width: 150,
		render: function (id, type, column, meta) {
			return '<a href="/documentation/'+branch+'/'+id+'" class="btn btn-md btn-primary">View</a>';
		}
 },
];

$(function () {
  var datatable = $('#adminTable').DataTable({
    "language": {
      "emptyTable": "No documentations available"
    },
    paging: true,
    searching:true,
    responsive: true,
    processing: true,
    "order": [[0, "desc"]],
    serverSide: true,
    ajax: 'list',
    columns: val,
    initComplete: function () {
      var api = this.api();
      $('#filter_by_folder').on('change', function() {
        api.column(1).search(this.value).draw();
     });
        $('#filter_by_tag').on('change', function() {
           api.column(2).search(this.value).draw();
        });
        $('#search').on('keyup', function() {
          api.column(0).search(this.value).draw();
       });
      // For each column
      api
          .columns()
          .eq(0)
          .each(function (colIdx) {
              // Set the header cell to contain the input element
              var cell = $('.filters th').eq(
                  $(api.column(colIdx).header()).index()
              );
              var title = $(cell).text();
              $(cell).html('<input type="text" placeholder="' + title + '" />');

              // On every keypress in this input
              $(
                  'input',
                  $('.filters th').eq($(api.column(colIdx).header()).index())
              )
                  .off('keyup change')
                  .on('change', function (e) {
                      // Get the search value
                      $(this).attr('title', $(this).val());
                      var regexr = '({search})'; //$(this).parents('th').find('select').val();

                      var cursorPosition = this.selectionStart;
                      // Search the column for that value
                      api
                          .column(colIdx)
                          .search(                              this.value != ''
                                  ? regexr.replace('{search}', '(((' + this.value + ')))')
                                  : '',
                              this.value != '',
                              this.value == ''
                          )
                          .draw();
                  })
                  .on('keyup', function (e) {
                      e.stopPropagation();

                      $(this).trigger('change');
                      $(this)
                          .focus()[0]
                          .setSelectionRange(cursorPosition, cursorPosition);
                  });
          });
  },

  });
  //   $('#filter_by_tag').on('change', function() {
  //     let val = $(this).val();
  // var filteredData = datatable
  // .column( 1 )
  // .data()
  // .filter( function ( value, index ) {
  //      return value == val;
  // } );
  // });
  //   datatable.search($(this).val().toLowerCase(), 'tag').draw();
  // });

});
