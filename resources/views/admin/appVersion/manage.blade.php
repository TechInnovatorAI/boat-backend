@extends('layouts.main')
@section('page')
    <link href="{{asset('/css/jquery_upload.style.css')}}" rel="stylesheet">
    <script src="{{ asset('dist/sweetalert.js') }}"></script>
    <link rel="stylesheet" href="{{ asset('dist/sweetalert.css') }}">
    <link href="https://cdn.datatables.net/rowreorder/1.2.8/css/rowReorder.dataTables.min.css" rel="stylesheet"
          type="text/css"/>

    <div id="page-wrapper">
        <div class="breadcrumb">
            <a href="/dashboard">Home</a> > <a href="/app-version/list">App Versions</a> > <a href="#">View</a>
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
                            <div class="col-md-5">
                                <div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <h2>Meta Data</h2>
                                        </div>
                                        <div class="col-md-6 pull-right mt-3">
                                            <a href="#" class="btn btn-md btn-primary" data-target='#editVersion'
                                               data-toggle="modal"> <i class="fa fa-edit"></i> &nbsp;Edit</a>
                                        </div>
                                    </div>
                                </div>
                                <hr>
                                <table class="table borderless">
                                    <tbody>
                                    <tr>
                                        <th>Version:</th>
                                        <td id="version">{{$version['version']}}</td>
                                    </tr>
                                    <tr>
                                        <th>Type:</th>
                                        <td id="type">{{$version['type']}}</td>
                                    </tr>
                                    <tr>
                                        <th>Default:</th>
                                        <td id="defaultVersion">{{$version['default'] ? 'True' : 'False'}}</td>
                                    </tr>
                                    <tr>
                                        <th>Release notes:</th>
                                        <td id="releaseNotes">{{$version['release_notes']}}</td>
                                    </tr>
                                    </tbody>
                                </table>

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
        @include('admin.appVersion.modal-update-version')
        <script type="text/javascript" src="{{ asset('js/appVersion/manage.js') }}"></script>
@endsection
@section('foot')
@endsection