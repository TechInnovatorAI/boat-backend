<!-- /.navbar-top-links -->

<div class="flex">
    <!-- Sidebar Toggle Checkbox -->
    <input type="checkbox" id="sidebar-toggle" class="hidden peer">

    <!-- Sidebar -->
    <div class="w-54 min-h-screen bg-gray-200 py-4 px-2 transition-all duration-300 ease-in-out peer-checked:w-6 overflow-hidden">
        <label for="sidebar-toggle" class="block text-left cursor-pointer">
            ☰
        </label>

        <!-- Navigation Items -->
        <div id="sidebar" class="flex px-2 w-100 bg-gray-200" role="navigation">
            <div class="mt-4">
                <!-- UsersGroup -->
                <details class="block mb-2 p-2 rounded-md border border-gray-300 shadow-md">
                    <summary class="text-gray-800">Users</summary>
                    <ul class="nav-second-level">
                        <li><a href="{{ url('users') }}" class="">&#8226; Users</a></li>
                        <li><a href="{{ url('teams') }}" class="">&#8226; Teams</a></li>
                        <li><a href="{{ url('roles') }}" class="">&#8226; Roles</a></li>
                        <li><a href="{{ url('permissions') }}" class="">&#8226; Permissions</a></li>
                    </ul>
                </details>

                <!-- Design Group -->
                <details class="block p-2 rounded-md border border-gray-300 shadow-md">
                    <summary class="text-gray-800">Design</summary>
                    <ul class="nav-second-level">
                        <li><a href={{ route('requirement.category.index') }} class="">&#8226; Requirements</a></li>
                    </ul>
                    <ul class="nav-second-level">
                        <li><a href={{ route('specification.category.index') }} class="">&#8226; Specifications</a></li>
                    </ul>
                </details>

                <!-- Yachts Group -->
                <details class="block p-2 rounded-md border border-gray-300 shadow-md">
                    <summary class="text-gray-800">Yachts</summary>
                    <ul class="nav-second-level">
                        <li><a href={{ route('admin.yacht.index') }} class="">&#8226; Yachts</a></li>
                    </ul>
                </details>

                <!-- Results Group -->
                <details class="block p-2 rounded-md border border-gray-300 shadow-md">
                    <summary class="text-gray-800">Results</summary>
                    <ul class="nav nav-second-level">
                        <li><a href="{{'ResultList' }}" class="">&#8226; Results</a></li>
                        <li><a href="/results/list" class="">&#8226; Results</a></li>
                        <li><a href="/results-master-assay/list" class="">&#8226; Results x Assay</a></li>
                    </ul>
                </details>

                <!-- Product Group -->
                <details class="block p-2 rounded-md border border-gray-300 shadow-md">
                    <summary class="text-gray-800">Products</summary>
                    <ul class="nav nav-second-level">
                        <li><a href="/products/list" class="">&#8226; Products</a></li>
                        <li><a href="/companies/list" class="">&#8226; Companies</a></li>
                        <li><a href="/brands/list" class="">&#8226; Brands</a></li>
                        <li><a href="/products-progress" class="">&#8226; Progress</a></li>
                        <li><a href="/products-version-assay" class="">&#8226; Assay Version</a></li>
                        <li><a href="/product-categories/list" class="">&#8226; Categories</a></li>
                    </ul>
                </details>


                <!-- Subscription Group -->
                <details class="block p-2 rounded-md border border-gray-300 shadow-md">
                    <summary class="text-gray-800">Subscriptions</summary>
                    <ul class="nav nav-second-level">
                        <li><a href="/affiliate/list">&#8226; Affiliates</a></li>
                        <li><a href="/user-subscriptions/list" class="">&#8226; Subscriptions</a></li>
                        <li><a href="/subscriptions-history/list" class="">&#8226; Events</a></li>
                    </ul>
                </details>

                <!-- Master Data Group -->
                <details class="block p-2 rounded-md border border-gray-300 shadow-md">
                    <summary class="text-gray-800">Master Data</summary>
                    <ul class="nav-second-level">
                        <li><a href="/database-tables">&#8226; Database</a></li>
                        <li><a href="/units/list">&#8226; Unit of Measure</a></li>
                        <li><a href="/unit-conversions/list">&#8226; Conversions</a></li>
                        <li><a href="/language-text/list">&#8226; Descriptions</a></li>
                        <li><a href="/master-assay/list">&#8226; Master Assay</a></li>
                        <li><a href="/diagnoses-illness/list">&#8226; Medical Conditions</a></li>
                        <li><a href="/consent/list">&#8226; Consents</a></li>
                        <li><a href="/images/list">&#8226; Images</a></li>
                    </ul>
                </details>

                <!-- App Configuration -->
                <details class="block p-2 rounded-md border border-gray-300 shadow-md">
                    <summary class="text-gray-800">Configuration</summary>
                    <ul class="nav nav-second-level">
                        <li><a href="/app-status" class="">&#8226; App Status</a></li>
                        <li><a href="/app-version/list" class="">&#8226; App Versions</a></li>
                        <li><a href="/action-log/list" class="">&#8226; Action Log</a></li>
                        <li><a href="/themes/list" class="">&#8226; Themes</a></li>
                        <li><a href="/country/list" class="">&#8226; Countries</a></li>
                        <li><a href="/subregion/list" class="">&#8226; Subregions</a></li>
                        <li><a href="/region/list" class="">&#8226; Regions</a></li>
                        <li><a href="/language/list" class="">&#8226; Languages</a></li>
                    </ul>
                </details>

                <details class="block p-2 rounded-md border border-gray-300 shadow-md">
                    <summary class="text-gray-800">Insights</summary>
                    <ul class="nav nav-second-level">
                        <li><a href="/reports" class="">&#8226; Reports</a></li>
                    </ul>
                </details>
            </div>

            <div class="sidebar-collapse" id="sidebar-collapse">
                <span class="fa collapse-arrow"></span>
            </div>
        </div>
    </div>
</div>
