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
                        <b>Results</b>
                    </div>
                    <input type="hidden" name="_token" value="{{ csrf_token() }}" id="csrf_id">
                    <!-- /.panel-heading -->
                    <div class="panel-body">
                        <x-auth-validation-errors class="mb-4" :errors="$errors"/>
                        <div>
                            <table class="table table-striped table-bordered table-hover" id="adminTable">
                                <thead>
                                <tr>
                                    <th>Id</th>
                                    <th>User</th>
                                    <th>Email</th>
                                    <th>Country</th>
                                    <th>Product</th>
                                    <th>Brand</th>
                                    <th>Company</th>
                                    <th>Date</th>
                                    <th>Result</th>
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
        <script src="{{asset('js/result/list.js')}}"></script>

    @endsection
</x-layout-admin>