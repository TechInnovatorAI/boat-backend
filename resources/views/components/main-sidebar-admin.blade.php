<!-- /.navbar-top-links -->
<div id="sidebar" class="w-48 h-screen overflow-y-auto bg-gray-500" role="navigation">

    <div>
        <ul class="nav nav-second-level">
            <li><a href="/dashboard" class="text-white">Dashboard</a></li>
        </ul>
        <!-- Product Group -->
        <ul class="nav nav-second-level">
            <li><a href="/products/list" class="text-white">Products</a></li>
            <li><a href="/companies/list" class="text-white">- Companies</a></li>
            <li><a href="/brands/list" class="text-white">- Brands</a></li>
            <li><a href="/products-progress" class="text-white">- Progress</a></li>
            <li><a href="/products-version-assay" class="text-white">- Assay Version</a></li>
            <li><a href="/product-categories/list" class="text-white">- Categories</a></li>
        </ul>

        <!-- Customer Group -->
        <ul class="nav nav-second-level">
            <li><a href="/customers/list" class="text-white">Customers</a></li>
            <li><a href="/results/list" class="text-white">-Results</a></li>
            <li><a href="/results-master-assay/list" class="text-white">-Results x Assay</a></li>
            <li><a href="/user-subscriptions/list" class="text-white">User Subscriptions</a></li>
            <li><a href="/subscriptions-history/list" class="text-white">Subscriptions Events</a></li>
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

<script type="text/javascript">
    $(document).on('click', '.navbar-toggle', function () {
        $(".hamburger").toggleClass("is-active");
        $('body').toggleClass('side-active')
        $('#adminTable').css('width', '100%');
        $(".masterAssayTable").DataTable().ajax.reload();
    });
</script>