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
                            Product Categories
                            <a class="btn btn-sm btn-primary" data-toggle="modal" data-target="#addProductCategory">
                                <i class="fa fa-plus"></i>
                                &nbsp;Add Product Category</a>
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
                                        <th>Name</th>
                                        <th>Description</th>
                                        <th>Approval</th>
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
    {{-- @include('productCategory.modal-add-product-category') --}}
    <input type="hidden" name="_token" id="csrf_id" value="{{ csrf_token() }}">
    <script src="{{asset('js/productCategory/list.js')}}"></script>

    @section('foot')
    @endsection

</x-admin-layout>