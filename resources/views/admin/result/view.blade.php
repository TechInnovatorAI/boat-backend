@extends('layouts.main')
@section('page')
    <!-- <link href="{{asset('/css/jquery_upload.style.css')}}" rel="stylesheet">
<script src="{{ asset('dist/sweetalert.js') }}"></script>
<link rel="stylesheet" href="{{ asset('dist/sweetalert.css') }}">
<link href="https://cdn.datatables.net/rowreorder/1.2.8/css/rowReorder.dataTables.min.css" rel="stylesheet" type="text/css" /> -->

    <div id="page-wrapper">
        <div class="breadcrumb">
            <a href="/dashboard">Home</a> > <a href="/results/list">Results</a> > <a href="#">View</a>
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
                            <div class="col-md-12" style="display: flex; align-items: center;">
                                <h3 style="margin-top: 0; border-bottom: 1px solid #000">Result -
                                    id {{$currentResultData['id']}}</h3>
                            </div>
                            <div class="col-md-12" style="display: flex; align-items: center;">
                                <h4 style="margin-top: 0;"><b>User:</b>
                                    @if (isset($currentResultData['user']))
                                        {{$currentResultData['user']['first_name']}} {{$currentResultData['user']['last_name']}}
                                        ({{$currentResultData['user']['email']}})
                                    @else
                                        No user data. Id {{$currentResultData['user_id']}}
                                    @endif
                                </h4>

                            </div>
                            <div class="col-md-12" style="display: flex; align-items: center;">
                                <h4 style="margin-top: 0;"><b>Date:</b> {{$currentResultData['date']}}</h4>
                            </div>
                            <div class="col-md-12" style="display: flex; align-items: center;">
                                <h4 style="margin-top: 0;"><b>Product:</b> {{$currentResultData['product']['name']}}
                                    ({{$currentResultData['product']['brand']['name']}} Brand)</h4>
                            </div>
                        </div>

                        <hr>
                        <h4>Result assays</h4>
                        @if (count($results))
                            @foreach($results as $result)
                                <div style="background-color: #f8f8f8; padding: 10px; font-size: 16px">
                                    <div><b>Master Assay:</b> {{$result['master_assay']['name']}} (id {{$result['id']}})
                                    </div>
                                    <div><b>Default
                                            UOM:</b> {{isset($result['uom']) ? $result['uom']['name'] : 'No uom name'}}
                                    </div>
                                    <div style="display: flex"><b>Value:</b>
                                        <div style="margin-left: 6px; background-color: {{$result['background_color']}};color: {{$result['text_color']}}; padding: 0px 10px;">{{$result['value']}}</div>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div style="margin-bottom: 10px">No assays for this result</div>
                        @endif

                        <hr>
                        <h4>Result images</h4>

                        @if (count($images))
                            <div style="background-color: #f8f8f8; padding: 10px; font-size: 16px; display: flex; flex-wrap: wrap;">
                                @foreach($images as $image)
                                    <div style="margin-right: 10px;">
                                        <div>{{$image['image']['name']}}</div>
                                        <img style="max-height: 300px; max-width: 300px;"
                                             src="/{{$image['image']['url']}}"/>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div>No images for this result</div>
                        @endif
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
@endsection
@section('foot')
    <!-- <script type="text/javascript" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script> -->
    <!-- <script type="text/javascript" src="https://cdn.datatables.net/rowreorder/1.2.8/js/dataTables.rowReorder.min.js"></script> -->
@endsection