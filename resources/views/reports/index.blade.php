@extends('layouts.main')
@section('page')
    <div id="page-wrapper">

        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">Reports</h1>
            </div>
            <!-- /.col-lg-12 -->
        </div>
        <!-- /.row -->
        <div class="row">
            <div class="col-lg-12">
                <div style="background-color: #f8f8f8; padding: 10px; border: 1px solid #e9e9e9;">
                    <div>
                        <label style="display:block;">User</label>
                        <select id="selectUser">
                            <option>Select user</option>
                            @foreach($users as $userId => $user)
                                <option value="{{$user->id}}">{{$user->email}}
                                    - {{$user->first_name}} {{$user->last_name}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div style="margin-top: 16px">
                        <label style="display:block;">Master Assay</label>
                        <select id="selectAssay">
                            <option>Select master assay</option>
                            @foreach($assays as $assayId => $assay)
                                <option value="{{$assay->id}}">{{$assay->name}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="report-error-msg"
                     style="display: none; margin-top: 20px; padding: 10px; background-color: #ffdede; border: 1px solid #f59393;">
                    No data found
                </div>

                <div class="select-uom-container"
                     style="display: none; margin-top: 20px; padding: 10px; background-color: #f8f8f8; border: 1px solid #e9e9e9;">
                    <div>Unit of measure:
                        <select id="selectedUom">
                            <option>Choose unit of measure</option>
                        </select>
                    </div>
                </div>

                <div class="graph-container" style="display: none">
                    <h3>Graph 1</h3>
                    <canvas id="myChart" width="400" height="100"></canvas>
                </div>

                <div class="graph-container" style="display: none">
                    <h3>Graph 2</h3>
                    <canvas id="myChart2" width="400" height="100"></canvas>
                </div>

                <div class="graph-container" style="display: none">
                    <h3>Graph 3</h3>
                    <canvas id="myChart3" width="400" height="100"></canvas>
                </div>
            </div>
        </div>
        <!-- /.row -->

        <!-- /.col-lg-4 -->
    </div>
    <!-- /.row -->
    </div>
    <input type="hidden" name="_token" id="csrf_id" value="{{ csrf_token() }}">
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.form/4.2.2/jquery.form.min.js"></script>
    <script src="{{asset('js/reports/list.js')}}"></script>

@endsection