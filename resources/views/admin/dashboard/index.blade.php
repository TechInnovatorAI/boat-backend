<x-admin-layout>

    <div>
        <!-- Customer Count -->
        <x-card href="{{ route('users.index')}}">
            <h4 class="grow">Customers</h4>
            <span>
                <div class="huge pr-6">{{$user_count}}</div>
                </span>
        </x-card>

        <!-- Result Count -->
        <x-card href="{{ route('ResultList')}}">
            <h4 class="grow">Results</h4>
            <span>
                <div class="huge pr-6">{{$result_count}}</div>
            </span>
        </x-card>

        <!-- Subscription List  -->
        <x-card href="{{ url('user-subscriptions/list') }}">
            <h4 class="grow">User Subscriptions</h4>
            <span>
                <div class="huge pr-6">{{$user_subscriptions_count}}</div>
            </span>
        </x-card>

        <!-- Subscription Events  -->
        <x-card href="{{ 'subscriptions-history/list' }}">
            <h4 class="grow">Subscription Events</h4>
            <span>
                <div class="huge pr-6">{{$subscriptions_history_count}}</div>
            </span>
        </x-card>

        <!-- Crew Diagnostic Measures -->
        <x-card href="{{ route('MasterAssayList')}}">
            <h4 class="grow">Crew Diagnostic Measures</h4>
            <span>
                <div class="huge pr-6">{{$result_master_assay_count}}</div>
            </span>
        </x-card>
        <!-- Crew Diagnostic Results x Measure  -->
        <x-card href="{{'results-master-assay/list'}}">
            <h4 class="grow">Crew Diagnostic Results x Measures</h4>
            <span>
                <div class="huge pr-6">{{$result_master_assay_count}}</div>
            </span>
        </x-card>

        <!-- Language Text  -->
        <x-card href="{{url('language-text/list')}}">
            <h4 class="grow">Results Descriptions</h4>
            <span>
                <div class="huge pr-6">{{$result_descriptions_count}}</div>
            </span>
        </x-card>

        <!-- Product Count  -->
        <x-card href="{{ 'products/list' }}">
            <h4 class="grow">Product List</h4>
            <span>
                <div class="huge pr-6">{{$product_count}}</div>
            </span>
        </x-card>

        <!-- Brands  -->
        <x-card href="{{ url('brands/list') }}">
            <h4 class="grow">Brand List</h4>
            <span>
                <div class="huge pr-6">{{$brand_count}}</div>
            </span>
        </x-card>

        <!-- Companies  -->
        <x-card href="{{ url('companies/list') }}">
            <h4 class="grow">Companies</h4>
            <span>
                <div class="huge pr-6">{{$company_count}}</div>
            </span>
        </x-card>

        <!-- Product Categories  -->
        <x-card href="{{ url('product-categories/list') }}">
            <h4 class="grow">Product Categories</h4>
            <span>
                <div class="huge pr-6">{{$product_categories_count}}</div>
            </span>
        </x-card>

        <!-- Medical Conditions  -->
        <x-card href="{{ url('diagnoses-illness/list') }}">
            <h4 class="grow">Medical Conditions</h4>
            <span>
                <div class="huge pr-6">{{$illness_count}}</div>
            </span>
        </x-card>

        <!-- Assay Count  -->
        <x-card href="{{ url('master-assay/list') }}">
            <h4 class="grow">Assay Count</h4>
            <span>
                <div class="huge pr-6">{{$assay_count}}</div>
            </span>
        </x-card>

        <!-- Units of Measure  -->
        <x-card href="{{url('units/list')}}">
            <h4 class="grow">Units of Measure</h4>
            <span>
                <div class="huge pr-6">{{$unit_count}}</div>
            </span>
        </x-card>

        <!-- Units of Measure  -->
        <x-card href="{{ url('unit-conversions/list') }}">
            <h4 class="grow">Units Conversion</h4>
            <span>
                <div class="huge pr-6">{{$unit_conversion_count}}</div>
            </span>
        </x-card>

</x-admin-layout>