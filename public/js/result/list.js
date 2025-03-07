var val = [
    {data: 'id', name: 'id'},
    {
        data: 'id', name: 'id',
        render: function (data, type, column, meta) {
            return (column?.user?.first_name ?? '') + ' ' + (column?.user?.last_name ?? '');
        }
    },
    {
        data: 'user_id', name: 'user_id',
        render: function (data, type, column, meta) {
            return column?.user?.email ? (column?.user?.email.length < 40 ? column?.user?.email : column?.user?.email.slice(0, 40) + '...') : '';
        }
    },
    {
        data: 'user', name: 'country', orderable: false,
        render: function (data, type, column, meta) {
            return column?.user?.get_country?.name ?? '-';
        }
    },
    {data: 'product.name', name: 'product', orderable: false},
    {data: 'product.brand.name', name: 'brand', orderable: false},
    {data: 'product.brand.company.name', name: 'company', orderable: false},
    {data: 'date', name: 'date'},
];

val.push({
    data: 'action',
    orderable: false,
    searchable: false,
    render: function (data, type, column, meta) {
        return '<a href="/results/view/' + column.id + '" class="btn btn-md btn-primary"> <i class="fa fa-gear"></i>&nbsp; View</a>';
    }
});

$(function () {
    $('#adminTable').DataTable({
        "language": {
            "emptyTable": "No results available"
        },
        paging: true,
        processing: true,
        serverSide: true,
        searching: false,
        "order": [[1, "desc"]],
        ajax: 'list',
        columns: val
    });
});