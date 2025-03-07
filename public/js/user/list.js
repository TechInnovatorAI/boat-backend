var val = [
    {data: 'ID', name: 'ID', orderable: true},
    {data: 'first_name', name: 'first_name', orderable: true},
    {data: 'last_name', name: 'last_name', orderable: true},
    {data: 'signin_method', name: 'signin_method', orderable: true},
    {
        data: 'dob', name: 'dob', orderable: true,
        render: function (data, type, column, meta) {
            return column.dob === null ? "-" : column.dob;
        }
    },
    {
        data: 'email',
        name: 'email',
        orderable: true,
        searchable: false,
        render: function (data, type, column, meta) {
            return column.user_status ? (column?.email?.length < 40 ? column?.email : column?.email?.slice(0, 40) + '...') : "-";
        }
    },
    {
        data: 'social_temp_email',
        name: 'social_temp_email',
        orderable: true,
        searchable: false,
        render: function (data, type, column, meta) {
            const socialEmail = column?.social_temp_email;
            const socialEmailTruncated = socialEmail ? (socialEmail.length <= 17 ? socialEmail : socialEmail.slice(0, 17) + '...') : '-';

            return column.user_status ? socialEmailTruncated : "-";
        }
    },
    {
        data: 'social_id',
        name: 'social_id',
        orderable: true,
        searchable: false,
        render: function (data, type, column, meta) {
            const socialId = column?.social_id;
            const socialIdTruncated = socialId ? (socialId.length <= 10 ? socialId : socialId.slice(0, 10) + '...') : '-';

            return column.user_status ? socialIdTruncated : "-";
        }
    },
    {
        data: 'get_country.name', name: 'country', orderable: true,
        render: function (data, type, column, meta) {
            if (column.get_country == null) {
                return '-';
            } else {
                return column.get_country.name;
            }
        }
    },
    {
        data: 'user_status',
        name: 'user_status',
        orderable: true,
        searchable: false,
        render: function (data, type, column, meta) {
            return column.user_status ? "Active" : "Inactive";
        }
    },
    {
        data: 'created_at', name: 'created_at', orderable: true,
        render: function (data, type, column, meta) {
            return column?.created_at ? column?.created_at.slice(0, 10) : "-";
        }
    },
    {
        data: 'action',
        name: 'action',
        orderable: false,
        searchable: false,
        render: function (data, type, column, meta) {
            if (column.user_status) {
                return '<a href="/customers/view/' + column.ID + '" class="btn btn-md btn-primary">View</a>';
            }

            return '';
        }
    }
];


$(function () {
    $('#adminTable').DataTable({
        "language": {
            "emptyTable": "No customers available, To add a customer click <a data-toggle='modal' data-target='#addCustomer'>here</a>"
        },
        paging: true,
        processing: true,
        serverSide: true,
        "order": [[0, "desc"]],
        ajax: '',
        columns: val
    });
});