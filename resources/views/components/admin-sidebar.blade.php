<!-- /.navbar-top-links -->
<div id="sidebar" class="flex px-4 w-48 bg-gray-200" role="navigation">

    <div>
        <!-- Product Group -->
        <ul class="">
            <li><a href="/products/list" class="a-black font-bold">Products</a></li>
            <li><a href="/companies/list" class="a-black">&#8226; Companies</a></li>
            <li><a href="/brands/list" class="a-black">&#8226; Brands</a></li>
            <li><a href="/products-progress" class="a-black">&#8226; Progress</a></li>
            <li><a href="/products-version-assay" class="a-black">&#8226; Assay Version</a></li>
            <li><a href="/product-categories/list" class="a-black">&#8226; Categories</a></li>
        </ul>

        <!-- Users Group -->
        <ul class="nav nav-second-level">
            <li><a href="{{ url('users') }}" class="a-black font-bold">Users</a></li>
            <li><a href="{{ url('roles') }}" class="">&#8226; Roles</a></li>
            <li><a href="{{ url('permissions') }}" class="">&#8226; Permissions</a></li>
            <li><a href="{{ url('teams') }}" class="">&#8226; Teams</a></li>
            <li><a href="{{'ResultList' }}" class="a-black">&#8226; Results broken</a></li>
            <li><a href="/results/list" class="a-black">&#8226; Results</a></li>
            <li><a href="/results-master-assay/list" class="a-black">&#8226; Results x Assay</a></li>

            <ul class="nav nav-second-level">
                <li><a href="/user-subscriptions/list" class="a-black font-bold">Subscriptions</a></li>
                <li><a href="/subscriptions-history/list" class="a-black">&#8226; Events</a></li>
            </ul>

            <!-- Requirements Group -->
            <ul class="nav nav-second-level">
                <li><a href="" class="text-white">Requirements</a></li>
                <li><a href={{ route('regulations.index') }} class="text-white">- Regulations</a></li>

            </ul>

            </li>
            <ul class="nav nav-second-level">
                <li><a href="/database-tables" class="text-white">Database</a></li>
                <li><a href="/units/list" class="text-white">Unit of Measure</a></li>
                <li><a href="/unit-conversions/list" class="text-white">Unit of Measure Conversions</a></li>
                <li><a href="/language-text/list" class="text-white">Result Descriptions</a></li>
                <li><a href="/master-assay/list" class="text-white">Master Assay</a></li>
                <li><a href="/diagnoses-illness/list" class="text-white">Diagnoses Illness</a></li>
                <li><a href="/consent/list" class="text-white">Consents</a></li>
                <li><a href="/affiliate/list" class="text-white">Affiliates</a></li>
                <li><a href="/images/list" class="text-white">Images</a></li>
                <li><a href="/themes/list" class="text-white">Themes</a></li>
                <li><a href="/country/list" class="text-white">Countries</a></li>
                <li><a href="/subregion/list" class="text-white">Subregions</a></li>
                <li><a href="/region/list" class="text-white">Regions</a></li>
                <li><a href="/language/list" class="text-white">Languages</a></li>
            </ul>
            </li>


            <li><a href="/reports" class="text-white">Reports</a></li>
            <li><a href="/app-status" class="text-white">App Status</a></li>
            <li><a href="/app-version/list" class="text-white">App Versions</a></li>
            <li><a href="/action-log/list" class="text-white">Action Log</a></li>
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
