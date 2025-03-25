<x-admin-layout>
    <style>
        .country-box {
            position: relative;
            border: 1px solid gray;
            width: 30px;
            height: 25px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        .country-box:hover, .country-box-select {
            background-color: lightblue;
        }

        .country-tooltip {
            visibility: hidden;
            background-color: black;
            color: #fff;
            text-align: center;
            border-radius: 6px;
            padding: 5px;
            white-space: nowrap;

            /* Position the tooltip */
            position: absolute;
            z-index: 1;
            bottom: 28;
        }

        .country-box:hover .country-tooltip {
            visibility: visible;
        }
    </style>
    <div id="page-wrapper">
        <div class="breadcrumb">
            <a href="/dashboard">Home</a> > <a href="/affiliate/list">Affiliate</a> > <a href="#">Manage</a>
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
                            <div class="col-md-10">
                                <div class="row">
                                    <div class="col-md-6">
                                        <h1>Affiliate</h1>
                                    </div>
                                </div>
                                <div>
                                    <div class="row">
                                        <div class="col-md-7">
                                            <h2>Meta Data</h2>
                                        </div>
                                        <div class="col-md-5 pull-right mt-3">
                                            @if ($affiliate['approval_status'])
                                                <a class="btn btn-md btn-primary btn-danger affiliate-unapprove"
                                                   data-id="{{$affiliate['id']}}">Deprecate</a>
                                            @else
                                                <a class="btn btn-md btn-primary btn-success affiliate-approve"
                                                   data-id="{{$affiliate['id']}}">Approve</a>
                                            @endif
                                            <a href="#" class="btn btn-md btn-primary affiliate-edit"> <i
                                                        class="fa fa-edit"></i> &nbsp;Edit</a>
                                            <a href="#" class="btn btn-md btn-primary affiliate-save"
                                               data-id="{{$affiliate['id']}}" style="display: none"> <i
                                                        class="fa fa-save"></i> &nbsp;Save</a>
                                            <a href="#" class="btn btn-md btn-danger affiliate-cancel"
                                               style="display: none"> <i class="fa fa-remove"></i> &nbsp;Cancel</a>
                                        </div>
                                    </div>
                                </div>
                                <hr>
                                <table class="table borderless">
                                    <tbody>
                                    <tr>
                                        <th>Affiliate Name:</th>
                                        <td id="affiliateName"> {{$affiliate->name}} </td>
                                        <td id="affiliateNameInput" style="float: right; display: none"><input
                                                    type="text" value={{$affiliate->name}} /></td>
                                    </tr>
                                    <tr>
                                        <th>Countries:</th>
                                    </tr>
                                    </tbody>
                                </table>

                                <div class="affiliates-countries-list" style="padding: 8px;background-color: #f5f5f5;">
                                    @foreach ($newData as $newDataKey => $newDataValue)
                                        <div class="region-box" style="margin-top: 4px;">
                                            @foreach ($regions as $regionKey => $regionValue)
                                                @if ($regionKey === $newDataKey)
                                                    <div style="display:flex; align-items: baseline; gap: 8px;">
                                                        <h2>{{$regionValue}}</h2>
                                                        <i class="fa fa-circle-thin region-check region-no-{{$newDataKey}}"
                                                           style="font-size: 26px; cursor: pointer; pointer-events: none;"></i>
                                                    </div>
                                                @endif
                                            @endforeach

                                            <div style="display: flex; gap: 12px;">
                                                @foreach ($newDataValue as $key => $value)
                                                    <div class="subregion-box">
                                                        @foreach ($subregions as $subregionKey => $subregionValue)
                                                            @if ($subregionKey === $key)
                                                                <div style="display:flex; align-items: baseline; gap: 4px;">
                                                                    <h5>{{$subregionValue}}</h5>
                                                                    <i class="fa fa-circle-thin subregion-check region-subregion-no-{{$newDataKey}} only-subregion-no-{{$key}}"
                                                                       style="font-size: 16px; cursor: pointer; pointer-events: none;"></i>
                                                                </div>
                                                            @endif
                                                        @endforeach

                                                        <div style="display: flex; flex-wrap: wrap; gap: 6px;">
                                                            @foreach ($value as $key2 => $value2)
                                                                <div class="country-box country-check {{$value2->isSelected ? 'country-box-select' : ''}} region-subregion-country-no-{{$newDataKey}} only-subregion-country-no-{{$key}} only-country-{{$value2->id}}"
                                                                     style="pointer-events: none;">
                                                                    {{$value2->alpha_2}}
                                                                    <span class="country-tooltip">{{$value2->name}}</span>
                                                                </div>

                                                            @endforeach
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>


                                        </div>
                                    @endforeach

                                </div>

                                <br>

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
    <script type="text/javascript" src="{{ asset('js/affiliate/manage.js') }}"></script>
</x-admin-layout>