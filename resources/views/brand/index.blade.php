<x-admin-layout>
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
                        <b>Brands</b>
                        <a data-toggle="modal" data-target="#addBrand" class="btn btn-sm btn-primary"><i
                                    class="fa fa-plus"></i>
                            &nbsp; Add Brand</a>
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
                                    <th>Name</th>
                                    <th>Description</th>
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
    {{-- @include('brand.modal-add-brand') --}}

    <input type="hidden" name="_token" id="csrf_id" value="{{ csrf_token() }}">

    @section('foot')
        <script>
            $.ajaxPrefilter(function (options, originalOptions, jqXHR) {
                options.async = true;
            });
        </script>
        <script type="text/javascript">
            var user_id = "{{$user_id}}";
            var brand_approval_url = "{{ url('brand_approval')}}";
            var brand_edit_url = "{{ url('brand/manage')}}";
        </script>
        <script src="{{asset('js/brand/list.js')}}"></script>

    @endsection
</x-admin-layout>
