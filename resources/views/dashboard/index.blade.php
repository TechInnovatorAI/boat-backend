<x-layout-admin>

    <div>
        <!-- Page Title -->
        <h2>Dashboard</h2>

        <!-- Customer Count -->
        <x-card href="{{ route('UserList')}}">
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
        <!-- Crew Diagnostic Measures -->
        <x-card href="{{ route('MasterAssayList')}}">
            <h4 class="grow">Crew Diagnostic Measures</h4>
            <span>
                <div class="huge pr-6">{{$result_master_assay_count}}</div>
            </span>
        </x-card>
        <!-- Crew Diagnostic Resulty x Measure  -->
        <x-card href="{{'results-master-assay/list'}}">
            <h4 class="grow">Crew Diagnostic Results x Measures</h4>
            <span>
                <div class="huge pr-6">{{$result_master_assay_count}}</div>
            </span>
        </x-card>

        <!-- Results Descriptions  -->
        <x-card href="{{url('language-text/list')}}">
            <h4 class="grow">Results Descriptions</h4>
            <span>
                <div class="huge pr-6">{{$result_descriptions_count}}</div>
            </span>
        </x-card>


        <div class="huge">{{$result_descriptions_count}}</div>
    </div>
    </div>
    <a href="{{url('language-text/list')}}">
        <div class="panel-footer">
            <span class="pull-left">View Details</span>
            <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>

            <div class="clearfix"></div>
        </div>
    </a>
    </div>
    </div>
    </div>
    <!-- /.row -->

    <hr class="hr-dashboard">

    <!-- /.row -->
    <div class="row flex-item-center">
        <div class="col-lg-3 col-md-6">
            <div class="panel panel-success">
                <div class="panel-heading">
                    <div class="row">
                        <div class="col-xs-3">
                            <i class="fa fa-shopping-cart fa-5x"></i>
                        </div>
                        <div class="col-xs-9 text-right">
                            <div class="huge">{{$product_count}}</div>
                            <div>Products</div>
                        </div>
                    </div>
                </div>
                <a href="{{'products/list'}}">
                    <div class="panel-footer">
                        <span class="pull-left">View Details</span>
                        <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>

                        <div class="clearfix"></div>
                    </div>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="panel panel-success">
                <div class="panel-heading">
                    <div class="row">
                        <div class="col-xs-3">
                            <i class="fa fa-support fa-5x"></i>
                        </div>
                        <div class="col-xs-9 text-right">
                            <div class="huge">{{$brand_count}}</div>
                            <div>Brands</div>
                        </div>
                    </div>
                </div>
                <a href="{{url('brands/list')}}">
                    <div class="panel-footer">
                        <span class="pull-left">View Details</span>
                        <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>

                        <div class="clearfix"></div>
                    </div>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="panel panel-success">
                <div class="panel-heading">
                    <div class="row">
                        <div class="col-xs-3">
                            <i class="fa fa-building-o fa-5x"></i>
                        </div>
                        <div class="col-xs-9 text-right">
                            <div class="huge">{{$company_count}}</div>
                            <div>Companies</div>
                        </div>
                    </div>
                </div>
                <a href="{{url('companies/list')}}">
                    <div class="panel-footer">
                        <span class="pull-left">View Details</span>
                        <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>

                        <div class="clearfix"></div>
                    </div>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="panel panel-success">
                <div class="panel-heading">
                    <div class="row">
                        <div class="col-xs-3">
                            <i class="fa fa-gears fa-5x"></i>
                        </div>
                        <div class="col-xs-9 text-right">
                            <div class="huge">{{$product_categories_count}}</div>
                            <div>Product Categories</div>
                        </div>
                    </div>
                </div>
                <a href="{{url('product-categories/list')}}">
                    <div class="panel-footer">
                        <span class="pull-left">View Details</span>
                        <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>

                        <div class="clearfix"></div>
                    </div>
                </a>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <hr class="hr-dashboard">

    <!-- /.row -->
    <div class="row flex-item-center">
        <div class="col-lg-3 col-md-6">
            <div class="panel panel-danger">
                <div class="panel-heading">
                    <div class="row">
                        <div class="col-xs-3">
                            <i class="fa fa-bug fa-5x"></i>
                        </div>
                        <div class="col-xs-9 text-right">
                            <div class="huge">{{$illness_count}}</div>
                            <div>Illnesses</div>
                        </div>
                    </div>
                </div>
                <a href="{{url('diagnoses-illness/list')}}">
                    <div class="panel-footer">
                        <span class="pull-left">View Details</span>
                        <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>

                        <div class="clearfix"></div>
                    </div>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="panel panel-danger">
                <div class="panel-heading">
                    <div class="row">
                        <div class="col-xs-3">
                            <i class="fa fa-compass fa-5x"></i>
                        </div>
                        <div class="col-xs-9 text-right">
                            <div class="huge">{{$assay_count}}</div>
                            <div>Master Assays</div>
                        </div>
                    </div>
                </div>
                <a href="{{url('master-assay/list')}}">
                    <div class="panel-footer">
                        <span class="pull-left">View Details</span>
                        <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>

                        <div class="clearfix"></div>
                    </div>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="panel panel-danger">
                <div class="panel-heading">
                    <div class="row">
                        <div class="col-xs-3">
                            <i class="fa fa-check-square fa-5x"></i>
                        </div>
                        <div class="col-xs-9 text-right">
                            <div class="huge">{{$unit_count}}</div>
                            <div>Units of Measures</div>
                        </div>
                    </div>
                </div>
                <a href="{{url('units/list')}}">
                    <div class="panel-footer">
                        <span class="pull-left">View Details</span>
                        <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>

                        <div class="clearfix"></div>
                    </div>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="panel panel-danger">
                <div class="panel-heading">
                    <div class="row">
                        <div class="col-xs-3">
                            <i class="fa fa-wrench fa-5x"></i>
                        </div>
                        <div class="col-xs-9 text-right">
                            <div class="huge">{{$unit_conversion_count}}</div>
                            <div>UOM Conversions</div>
                        </div>
                    </div>
                </div>
                <a href="{{url('unit-conversions/list')}}">
                    <div class="panel-footer">
                        <span class="pull-left">View Details</span>
                        <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>

                        <div class="clearfix"></div>
                    </div>
                </a>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <hr class="hr-dashboard">

    <!-- /.row -->
    <div class="row flex-item-center">
        <div class="col-lg-3 col-md-6">
            <div class="panel panel-warning">
                <div class="panel-heading">
                    <div class="row">
                        <div class="col-xs-3">
                            <i class="fa fa-hospital-o fa-5x"></i>
                        </div>
                        <div class="col-xs-9 text-right">
                            <div class="huge">{{$user_subscriptions_count}}</div>
                            <div>User Subscriptions</div>
                        </div>
                    </div>
                </div>
                <a href="{{url('user-subscriptions/list')}}">
                    <div class="panel-footer">
                        <span class="pull-left">View Details</span>
                        <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>

                        <div class="clearfix"></div>
                    </div>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="panel panel-warning">
                <div class="panel-heading">
                    <div class="row">
                        <div class="col-xs-3">
                            <i class="fa fa-briefcase fa-5x"></i>
                        </div>
                        <div class="col-xs-9 text-right">
                            <div class="huge">{{$subscriptions_history_count}}</div>
                            <div>Subscriptions Events</div>
                        </div>
                    </div>
                </div>
                <a href="{{'subscriptions-history/list'}}">
                    <div class="panel-footer">
                        <span class="pull-left">View Details</span>
                        <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>

                        <div class="clearfix"></div>
                    </div>
                </a>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <!-- /.col-lg-4 -->
    </div>
    <!-- /.row -->
    </div>
</x-layout-admin>