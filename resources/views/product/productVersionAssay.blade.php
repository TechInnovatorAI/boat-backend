<x-admin-layout>
    <div id="page-wrapper">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12">
                    <h1 class="page-header"></h1>
                </div>
                <!-- /.col-lg-12 -->
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            Products Version Assay
                        </div>
                        <!-- /.panel-heading -->
                        <div class="panel-body">
                            <x-auth-session-status class="mb-4" :status="session('status')"/>

                            <!-- Validation Errors -->
                            <x-auth-validation-errors class="mb-4" :errors="$errors"/>
                            <div>
                                <table class="table table-striped table-bordered table-hover" id="adminTable">
                                    <thead>
                                    <tr>
                                        <th>Id</th>
                                        <th>Master Assay</th>
                                        <th>Brand</th>
                                        <th>Product name</th>
                                        <th>Product version</th>
                                        <th>Manage</th>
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
    </div>
    <input type="hidden" name="_token" id="csrf_id" value="{{ csrf_token() }}">
    <script src="{{asset('js/product/productVersionAssay.js')}}"></script>

</x-admin-layout>