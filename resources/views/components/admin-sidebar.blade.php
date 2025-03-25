<!-- /.navbar-top-links -->
<div id="sidebar" class="flex px-4 w-48 bg-gray-200" role="navigation">

    <div>
        <!-- UsersGroup -->
        <details class="block p-2 rounded-md border border-gray-300 shadow-md">
            <summary class="text-gray-800">User Management</summary>
            <ul class="nav-second-level">
                <li><a href="{{ url('users') }}" class="">&#8226; Users</a></li>
                <li><a href="{{ url('teams') }}" class="">&#8226; Teams</a></li>
                <li><a href="{{ url('roles') }}" class="">&#8226; Roles</a></li>
                <li><a href="{{ url('permissions') }}" class="">&#8226; Permissions</a></li>
            </ul>
        </details>

        <!-- Requirements Group -->
        <details class="block p-2 rounded-md border border-gray-300 shadow-md">
            <summary class="text-gray-800">Requirements</summary>
            <ul class="nav-second-level">
                <li class="font-bold">Requirements</li>
                <li><a href="" class="">&#8226; Requirements</a></li>
                <li><a href={{ route('regulations.index') }} class="">&#8226; Regulations</a></li>
            </ul>
        </details>

        <!-- Results Group -->
        <ul class="nav nav-second-level">
            <li class="font-bold">User Results</li>
            <li><a href="{{'ResultList' }}" class="">&#8226; Results</a></li>
            <li><a href="/results/list" class="">&#8226; Results</a></li>
            <li><a href="/results-master-assay/list" class="">&#8226; Results x Assay</a></li>
        </ul>

        <!-- Product Group -->
        <ul class="">
            <li><a href="/products/list" class="font-bold">Products</a></li>
            <li><a href="/companies/list" class="">&#8226; Companies</a></li>
            <li><a href="/brands/list" class="">&#8226; Brands</a></li>
            <li><a href="/products-progress" class="">&#8226; Progress</a></li>
            <li><a href="/products-version-assay" class="">&#8226; Assay Version</a></li>
            <li><a href="/product-categories/list" class="">&#8226; Categories</a></li>
        </ul>


        <!-- Subscription Group -->
        <ul class="nav nav-second-level">
            <li><a href="/user-subscriptions/list" class="font-bold">Subscriptions</a></li>
            <li><a href="/subscriptions-history/list" class="">&#8226; Events</a></li>
        </ul>

        <!-- Master Data Group -->
        <details class="block p-2 rounded-md border border-gray-300 shadow-md">
            <summary class="text-gray-800">Master Data</summary>
            <ul class="nav-second-level">
                <li><a href="/database-tables">&#8226; Database</a></li>
                <li><a href="/units/list">&#8226; Unit of Measure</a></li>
                <li><a href="/unit-conversions/list">&#8226; Unit of Measure Conversions</a></li>
                <li><a href="/language-text/list">&#8226; Result Descriptions</a></li>
                <li><a href="/master-assay/list">&#8226; Master Assay</a></li>
                <li><a href="/diagnoses-illness/list">&#8226; Diagnoses Illness</a></li>
                <li><a href="/consent/list">&#8226; Consents</a></li>
                <li><a href="/affiliate/list">&#8226; Affiliates</a></li>
                <li><a href="/images/list">&#8226; Images</a></li>
            </ul>
        </details>

        <!-- App Configuration -->
        <ul class="nav nav-second-level">
            <li class="font-bold">App Configuration</li>
            <li><a href="/themes/list" class="">&#8226; Themes</a></li>
            <li><a href="/country/list" class="">&#8226; Countries</a></li>
            <li><a href="/subregion/list" class="">&#8226; Subregions</a></li>
            <li><a href="/region/list" class="">&#8226; Regions</a></li>
            <li><a href="/language/list" class="">&#8226; Languages</a></li>
        </ul>


        <li><a href="/reports" class="">Reports</a></li>
        <li><a href="/app-status" class="">App Status</a></li>
        <li><a href="/app-version/list" class="">App Versions</a></li>
        <li><a href="/action-log/list" class="">Action Log</a></li>
        </ul>
    </div>

    <div class="sidebar-collapse" id="sidebar-collapse">
        <span class="fa collapse-arrow"></span>
    </div>
</div>

{{--<script type="text/javascript">--}}
{{--    $(document).on('click', '.navbar-toggle', function () {--}}
{{--        $(".hamburger").toggleClass("is-active");--}}
{{--        $('body').toggleClass('side-active')--}}
{{--        $('#adminTable').css('width', '100%');--}}
{{--        $(".masterAssayTable").DataTable().ajax.reload();--}}
{{--    });--}}
{{--</script>--}}
