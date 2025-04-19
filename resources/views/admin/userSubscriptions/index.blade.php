<x-admin-layout>
    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header"></h1>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12">
                <x-auth-session-status class="mb-4" :status="session('status')"/>

                <!-- Validation Errors -->
                <x-auth-validation-errors class="mb-4" :errors="$errors"/>
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <b> User Subscriptions </b>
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
                                    <th>User Id</th>
                                    <th>Product Id</th>
                                    <th>Original Transaction</th>
                                    <!-- <th>Subscription Id</th> -->
                                    <th>Device Type</th>
                                    <th>Auto Renew</th>
                                    <th>Ends At</th>
                                    <th>Status</th>
                                    <th>Created at</th>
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
    <input type="hidden" name="_token" id="csrf_id" value="{{ csrf_token() }}">
    <script src="{{asset('js/userSubscriptions/list.js')}}"></script>

</x-admin-layout>