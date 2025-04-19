<x-layout-admin>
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
                            Diagnoses Illness
                            <a class="btn btn-sm btn-primary" href="/diagnoses-illness/add"> <i class="fa fa-plus"></i>
                                &nbsp;Add Diagnoses Illness</a>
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
                                        <th>ICD 11 Code</th>
                                        <th>ICD 10 Code</th>
                                        <th>Type</th>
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
    <input type="hidden" name="_token" id="csrf_id" value="{{ csrf_token() }}">
    <script src="{{asset('js/diagnosesIllness/list.js')}}"></script>
</x-layout-admin>