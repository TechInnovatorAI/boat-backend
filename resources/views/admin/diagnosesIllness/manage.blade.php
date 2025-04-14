@extends('layouts.main')
@section('page')
    <div id="page-wrapper">
        <div class="breadcrumb">
            <a href="/dashboard">Home</a> > <a href="/diagnoses-illness/list">Diagnoses Illness</a> > <a
                    href="#">Manage</a>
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
                                    <div class="col-md-8">
                                        <h1>Diagnoses Illness</h1>
                                    </div>
                                </div>
                                <div>
                                    <div class="row">
                                        <div class="col-md-7">
                                            <h2>Meta Data</h2>
                                        </div>
                                        <div class="col-md-5 pull-right mt-3">
                                            <a href="#" class="btn btn-md btn-custom btn-primary"
                                               data-target='#editDiagnosesIllness' data-toggle="modal"> <i
                                                        class="fa fa-edit"></i> &nbsp;Edit</a>
                                        </div>
                                    </div>
                                </div>
                                <hr>
                                <table class="table borderless">
                                    <tbody>
                                    <tr>
                                        <th>Diagnoses Illness Name:</th>
                                        <td id="name"> {{$diagnosesIllness->name}}</td>
                                    </tr>
                                    <tr>
                                    <tr>
                                        <th>ICD 11 Code:</th>
                                        <td id="icdCode"> {{$diagnosesIllness->icd_code}}</td>
                                    </tr>
                                    <tr>
                                        <th>ICD 10 Code:</th>
                                        <td id="icd10Code"> {{$diagnosesIllness->icd10_code}}</td>
                                    </tr>
                                    <tr>
                                        <th>Type:</th>
                                        <td id="type"> {{ucfirst($diagnosesIllness->type)}}</td>
                                    </tr>
                                    <tr>
                                        <th>Approval status:</th>
                                        <td id="status">
                                            @if($diagnosesIllness->status)
                                                <span style="color: green;">Approved</span>
                                            @else
                                                <span style="color: orange;">In review</span>
                                            @endif
                                        </td>
                                    </tr>
                                    </tbody>
                                </table>
                                <hr>
                                <table class="table borderless">
                                    <tbody>
                                    @if(!empty($languageEN))
                                        <tr>
                                            <th>{{$languageEN->name}}:</th>
                                            <td>{{ isset($data_en['text']) ? $data_en['text'] : '' }}</td>
                                            <td class="text-right">
                                                <a href="/diagnoses-illness/update/{{$data_en->id}}"
                                                   class="btn btn-md btn-primary"> <i class="fa fa-edit"></i> &nbsp;
                                                    Edit </a>
                                            </td>
                                        </tr>
                                    @endif
                                    @foreach($languages as $lId => $language)
                                        <tr>
                                            <th>{{$language}}:</th>
                                            <td>{{ isset($data_text[$lId]) ? $data_text[$lId] : '' }}</td>
                                            <td class="text-right">
                                                <a href="/diagnoses-illness/update/{{$data_id[$lId]}}"
                                                   class="btn btn-md btn-primary"> <i class="fa fa-edit"></i> &nbsp;
                                                    Edit </a>
                                            </td>
                                        </tr>
                                    @endforeach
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
    @include('admin.diagnosesIllness.modal-update-diagnoses-illness')
    <script type="text/javascript" src="{{ asset('js/diagnosesIllness/manage.js') }}"></script>
@endsection
@section('foot')
@endsection