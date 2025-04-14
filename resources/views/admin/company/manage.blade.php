@extends('layouts.main')
@section('page')
    <div id="page-wrapper">
        <div class="breadcrumb">
            <a href="/dashboard">Home</a> > <a href="/companies/list">Company</a> > <a href="#">Manage</a>
        </div>
        <!-- /.row -->
        <div class="row">
            <div class="col-lg-12">
                <div class="panel panel-default">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a><strong>
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li><strong>{{ $error }}</strong></li>
                                    @endforeach
                                </ul>
                        </div>
                    @endif
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="row">
                                    <div class="col-md-6">
                                        <h1>Company</h1>
                                    </div>
                                </div>
                                <div>
                                    <div class="row">
                                        <div class="col-md-7">
                                            <h2>Meta Data</h2>
                                        </div>
                                        <div class="col-md-5 pull-right mt-3">
                                            @if ($company['approval_status'])
                                                <a class="btn btn-md btn-primary btn-danger company-unapprove"
                                                   data-id="{{$company['id']}}">Deprecate</a>
                                            @else
                                                <a class="btn btn-md btn-primary btn-success company-approve"
                                                   data-id="{{$company['id']}}">Approve</a>
                                            @endif
                                            <a href="#" class="btn btn-md btn-custom btn-primary"
                                               data-target='#editCompany' data-toggle="modal"> <i
                                                        class="fa fa-edit"></i> &nbsp;Edit</a>
                                        </div>
                                    </div>
                                </div>
                                <hr>
                                <table class="table borderless">
                                    <tbody>
                                    <tr>
                                        <th>Company Name:</th>
                                        <td id="companyName"> {{$company->name}} </td>
                                    </tr>
                                    <tr>
                                        <th>Website:</th>
                                        <td id="website"><a href="{{$company['website']}}" target="_blank">{{substr($company['website'], 0,
                        25)}}...</a>
                                    </tr>
                                    <tr>
                                        <th>Address:</th>
                                        <td id="address">{{$company->address}} </td>
                                    </tr>
                                    </tbody>
                                </table>
                                <div class="row">
                                    <div class="col-md-7">
                                        <h2>Brands</h2>
                                    </div>
                                </div>
                                <hr>
                                <table class="table borderless" id="adminTable">
                                    <thead>
                                    <tr>
                                        <th>Brand Name</th>
                                        <th>URL</th>
                                        <th>Status</th>
                                    </tr>
                                    </thead>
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
                            <div class="col-md-2">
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
    <input type="hidden" name="_token" value="{{ csrf_token() }}" id="csrf_id">
    @include('admin.company.modal-update-company')
    <script type="text/javascript" src="{{ asset('js/company/manage.js') }}"></script>
@endsection
@section('foot')
@endsection