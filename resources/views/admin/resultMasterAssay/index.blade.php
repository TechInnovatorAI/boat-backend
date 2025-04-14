<x-layout-admin>

    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header"></h1>
            </div>
            <!-- /.col-lg-12 -->
        </div>
        <div class="row">
            <div class="col-lg-12">
                <x-auth-session-status class="mb-4" :status="session('status')"/>

                <!-- Validation Errors -->
                <x-auth-validation-errors class="mb-4" :errors="$errors"/>
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <b>Master Assays Results</b>
                    </div>
                    <input type="hidden" name="_token" value="{{ csrf_token() }}" id="csrf_id">
                    <!-- /.panel-heading -->
                    <div class="panel-body  resultPage">
                        <x-auth-validation-errors class="mb-4" :errors="$errors"/>
                        <div>

                            <div class="row m-b-2">
                                <div class="d-flex align-items-center col-md-3">
                                    <label class="mr-3 mb-0 d-none d-md-block">Search:</label>
                                    <input type="text" name="" class="form-control" id="search" value="">
                                </div>
                                <div class="d-flex align-items-center col-md-3 mb-2">
                                    <label class="mr-3 mb-0 d-none d-md-block">User:</label>
                                    <select name="user_id" id="filter_by_user" class="form-control">
                                        <option value="0">Select User</option>
                                        @foreach($users as $user)
                                            <option value="{{ $user->id }}">{{$user->first_name." ".$user->last_name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="d-flex align-items-center col-md-3 mb-2">
                                    <label class="mr-3 mb-0 d-none d-md-block">Master Assay:</label>
                                    <select name="user_id" id="filter_by_master_assay" class="form-control">
                                        <option value="0">Select Master Assay</option>
                                        @foreach($masterAssay as $masterAssayId => $masterAssayName)
                                            <option value="{{ $masterAssayId }}">{{$masterAssayName}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="d-flex align-items-center col-md-3">
                                    <label class="mr-3 mb-0 d-none d-md-block">Date:</label>
                                    <input type="text" name="" class="form-control" id="date_filter" value="">
                                </div>
                            </div>
                            <table class="table table-striped table-bordered table-hover" id="adminTable">
                                <thead>
                                <tr>
                                    <th>Id</th>
                                    <th>Result Id</th>
                                    <th>User</th>
                                    <th>Date</th>
                                    <th>Brand</th>
                                    <th>Product</th>
                                    <th>Master Assay</th>
                                    <th>Result</th>
                                    <th>Default UOM</th>
                                </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                    <!-- /.panel-body -->
                </div>
                <!-- /.panel -->
            </div>
            <!-- /.col-lg-12 -->
        </div>
    </div>

    <input type="hidden" name="_token" id="csrf_id" value="{{ csrf_token() }}">

    @section('foot')

        <script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
        <script type="text/javascript"
                src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>

        <script src="{{asset('js/resultMasterAssay/list.js')}}"></script>

        @endsection

        </x-layout-main>