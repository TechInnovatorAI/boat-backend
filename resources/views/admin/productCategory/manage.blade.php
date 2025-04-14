@extends('layouts.main')
@section('page')
    <div id="page-wrapper">
        <div class="breadcrumb">
            <a href="/dashboard">Home</a> > <a href="/product-categories/list">Product Categories</a> > <a href="#">Manage</a>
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
                                <div class="row">
                                    <div class="col-md-6">
                                        <h1>Product Category</h1>
                                    </div>
                                </div>
                                <div>
                                    <div class="row">
                                        <div class="col-md-7">
                                            <h2>Meta Data</h2>
                                        </div>
                                        <div class="col-md-5 pull-right mt-3">
                                            @if ($productCategory['approval_status'])
                                                <a class="btn btn-md btn-primary btn-danger product-category-unapprove"
                                                   data-id="{{$productCategory['id']}}">Deprecate</a>
                                            @else
                                                <a class="btn btn-md btn-primary btn-success product-category-approve"
                                                   data-id="{{$productCategory['id']}}">Approve</a>
                                            @endif
                                            <a href="#" class="btn btn-md btn-custom btn-primary" data-target='#editpc'
                                               data-toggle="modal"> <i class="fa fa-edit"></i> &nbsp;Edit</a>
                                        </div>
                                    </div>
                                </div>
                                <hr>
                                <table class="table borderless">
                                    <tbody>
                                    <tr>
                                        <th>Name:</th>
                                        <td id="name"> {{$productCategory->name}} </td>
                                    </tr>
                                    <tr>
                                        <th>Description:</th>
                                        <td id="description">{{$productCategory->description}} </td>
                                    </tr>
                                    </tbody>
                                </table>
                                <div class="row">
                                    <div class="col-md-7">
                                        <h2>Products</h2>
                                    </div>
                                </div>
                                <hr>
                                <table class="table borderless" id="adminTable">
                                    <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Brand</th>
                                        <th>Company</th>
                                        <th>Data Source</th>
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
    @include('admin.productCategory.modal-update-product-category')
    <script type="text/javascript" src="{{ asset('js/productCategory/manage.js') }}"></script>
@endsection
@section('foot')
@endsection