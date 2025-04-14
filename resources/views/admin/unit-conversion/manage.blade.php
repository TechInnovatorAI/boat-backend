@extends('layouts.main')
@section('page')
    <link href="{{asset('/css/jquery_upload.style.css')}}" rel="stylesheet">
    <script src="{{ asset('dist/sweetalert.js') }}"></script>
    <link rel="stylesheet" href="{{ asset('dist/sweetalert.css') }}">
    <link href="https://cdn.datatables.net/rowreorder/1.2.8/css/rowReorder.dataTables.min.css" rel="stylesheet"
          type="text/css"/>

    <div id="page-wrapper">
        <div class="breadcrumb">
            <a href="/dashboard">Home</a> > <a href="/unit-conversions/list">Unit of Measure Conversion</a> > <a
                    href="#">View</a>
        </div>
        <!-- /.row -->
        <div class="row">
            <div class="col-lg-12">
                <div class="panel panel-default">
                    <div class="panel-body">
                        <x-auth-session-status class="mb-4" :status="session('status')"/>

                        <!-- Validation Errors -->
                        <x-auth-validation-errors class="mb-4" :errors="$errors"/>
                        <div class="row">
                            <div class="col-md-8">
                                <div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <h2>Meta Data</h2>
                                        </div>
                                        <div class="col-md-6 pull-right mt-3">
                                            @if ($unit_conversion['approval_status'])
                                                <a class="btn btn-md btn-primary btn-danger unit-conversion-unapprove"
                                                   data-id="{{$unit_conversion['id']}}">Deprecate</a>
                                            @else
                                                <a class="btn btn-md btn-primary btn-success unit-conversion-approve"
                                                   data-id="{{$unit_conversion['id']}}">Approve</a>
                                            @endif
                                            <a href="#" class="btn btn-md btn-primary" data-target='#editUnitConversion'
                                               data-toggle="modal"> <i class="fa fa-edit"></i> &nbsp;Edit</a>
                                        </div>
                                    </div>
                                </div>
                                <hr>
                                <table class="table borderless">
                                    <tbody>
                                    <tr>
                                        <th>Unit of Measure From:</th>
                                        <td id="unitNameFrom">{{$unit_name_from}}</td>
                                    </tr>
                                    <tr>
                                        <th>Conversion Factor:</th>
                                        <td id="conversionFactor">{{$unit_conversion['conversion_factor']}}</td>
                                    </tr>
                                    <tr>
                                        <th>Unit of Measure To:</th>
                                        <td id="unitNameTo">{{$unit_name_to}}</td>
                                    </tr>
                                    </tbody>
                                </table>

                                <div class="form-group">
                                    <label>Action log</label>
                                    <hr>
                                    <br>
                                    @if (count($logs) > 0)
                                        <div>
                                            @foreach ($logs as $key => $input)
                                                <div><b>{{$input->created_at}}</b> - {{$input->details}} by
                                                    <b>{{$input->user->first_name}} {{$input->user->last_name}}</b>
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <div>No logs</div>
                                    @endif
                                </div>

                            </div>
                            <!-- /.row (nested) -->
                        </div>
                        <!-- /.panel-body -->
                    </div>
                    <!-- /.panel -->
                </div>
                <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->
        </div>
        @include('admin.unit-conversion.modal-update-unit-conversion')
        <script type="text/javascript" src="{{ asset('js/unit-conversion/manage.js') }}"></script>
@endsection
@section('foot')
@endsection