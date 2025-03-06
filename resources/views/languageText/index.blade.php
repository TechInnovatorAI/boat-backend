<x-layout-admin>
    <script src="{{ asset('dist/sweetalert.js') }}"></script>
    <link rel="stylesheet" href="{{ asset('dist/sweetalert.css') }}">
    <div id="page-wrapper">
        <div>
            <div class="row">
                <div class="col-lg-12">
                    <h1 class="page-header v-hidden"></h1>
                </div>
                <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->
            <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            Result Description
                            <a href="/language-text/add" class="btn btn-sm btn-primary"> <i class="fa fa-plus"></i>
                                &nbsp;Add Result Description</a>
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
                                        <th>Text</th>
                                        <th>Type</th>
                                        <th>Approval</th>
                                        <th>Action</th>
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
    <script src="{{ asset('js/languageText/list.js') }}"></script>


</x-layout-admin>