@extends('layouts.main')
@section('page')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.4.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/jquery.validate.min.js"></script>
    <input type="hidden" name="_token" value="{{ csrf_token() }}" id="csrf_id">
    <link href="{{asset('/css/jquery_upload.style.css')}}" rel="stylesheet">
    <script src="{{ asset('dist/sweetalert.js') }}"></script>
    <link rel="stylesheet" href="{{ asset('dist/sweetalert.css') }}">
    <link href="https://code.jquery.com/ui/1.10.4/themes/ui-lightness/jquery-ui.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-1.10.2.js"></script>
    <script src="https://code.jquery.com/ui/1.10.4/jquery-ui.js"></script>
    <div id="page-wrapper">
        <div class="breadcrumb">
            <a href="/dashboard">Home</a> > <a href="/products/list">Products</a> > <a
                    href="/product/manage/{{$assayTemplate->product_id}}">Manage</a> > <a href="#">Measure</a>
        </div>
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
                    {{ Form::open(array('method' => 'post','role'=>"form",'id'=>'formSaveColumns')) }}
                    <input type="hidden" id="templateId" value="{{ $id }}">
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-md-8">
                                <div>
                                    <div class="row">
                                        <div class="col-md-5">
                                            <h2>Measure</h2>
                                        </div>
                                        <div class="col-md-7 pull-right mt-3">
                                            <a href="/product/manage/{{$assayTemplate->product_id}}"
                                               class="btn btn-md btn-primary"><i class="fa fa-reply"></i>&nbsp;Back</a>
                                            <a href="#" class="btn btn-md btn-primary" data-target='#editMeasure'
                                               data-toggle="modal"><i class="fa fa-edit"></i>&nbsp;Edit</a>
                                            <button type="submit" class="btn btn-md btn-primary"><i
                                                        class="fa fa-save"></i>&nbsp;Save
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <hr>
                                <table class="table borderless">
                                    <tbody>
                                    <tr>
                                        <th>Master Assay:</th>
                                        <td id="dataType"> {{ isset($assayTemplate->master) ? $assayTemplate->master->name : ''}} </td>
                                    </tr>
                                    <tr>
                                        <th>Assay Label:</th>
                                        <td id="label"> {{ $assayTemplate->assay_label }} </td>
                                    </tr>
                                    <tr>
                                        <th>Time</th>
                                        <td id="time">{{ $assayTemplate->assay_time ? $assayTemplate->assay_time." Seconds" : "--" }} </td>
                                    </tr>
                                    <tr>
                                        <th>Unit conversion base</th>
                                        <td id="unitConversionBase">{{ isset($assayTemplate->unitConversionBaseData) ? $assayTemplate->unitConversionBaseData->name : ''}} </td>
                                    </tr>
                                    </tbody>
                                </table>
                                <div>
                                    <a href="#" class="btn btn-md btn-primary add-column"><i class="fa fa-plus"></i>
                                        &nbsp;
                                        Add Column</a>
                                </div>
                            </div>
                            <!-- /.row (nested) -->
                        </div>

                        @php
                            $phProductCategory = 3;
                            $isPhProductCategory = $product->product_category_id === $phProductCategory
                        @endphp
                        <div>
                            <div class="scrollmenu" id="sortable">
                                <div style="max-width: fit-content;">
                                    <label style="padding-bottom: 0; padding-top: 4px;">&nbsp;</label>
                                    @foreach($units as $unit)
                                        <label class="pb-10" style="padding: 0">{{ $unit->unit->name }}</label>
                                    @endforeach
                                    @if ($qualitativeExists)
                                        <label class="pt-9" style="border-top: 1px solid; padding: 0">Graph value ->
                                            Qualitative</label>
                                    @endif
                                    <label class="pt-9 pb-10 mb-9" style="border-bottom: 1px solid; padding: 0">Graph
                                        base value -> {{ $baseUnit ? $baseUnit->name : 'NOT SET'}} </label>
                                    @foreach($unitMasterAssay as $unitMasterUnique)
                                        <label class="pb-10" style="padding: 0">Graph value
                                            ->{{ $unitMasterUnique->name }}</label>
                                    @endforeach
                                    <label class="pt-10"
                                           style="border-top: 1px solid; padding-bottom: 0; padding-top: 0 !important;">Visible </label>
                                    <label class="pt-0" style="padding-bottom: 0; padding-top: 0 !important;">Read
                                        Only</label>
                                    <label style="padding-bottom: 0;">Description</label>
                                    <label style="padding-bottom: 0;">Image</label>
                                    <label class="pt-6" style="padding-bottom: 0">Background</label>

                                    @if ($isPhProductCategory)
                                        <label class="pt-6" style="padding-bottom: 0">Background Second</label>
                                        <label class="pt-6" style="padding-bottom: 0">Background Third</label>
                                    @endif

                                    <label class="pt-6" style="padding-bottom: 0;">Text Color</label>
                                    <label>&nbsp;</label>
                                </div>

                                @foreach($templates as $key => $template)

                                    @php $valQualitative = '' @endphp
                                    @php $valBase = '' @endphp
                                    @foreach($template['unitValue'] as $uvalue)
                                        @php
                                            if($uvalue['unit_id'] === 7) {
                                            $valQualitative = is_null($uvalue['value_graph']) ? '' : number_format((float)($uvalue['value_graph'] / 100), 6, '.', '');
                                            }
                                            if($baseUnit && $uvalue['unit_id'] === $baseUnit->id) {
                                            $valBase = is_null($uvalue['value_graph']) ? '' : number_format((float)($uvalue['value_graph'] / 100), 6, '.', '');
                                            }
                                        @endphp
                                    @endforeach

                                    <div class="valueHtml cursor-move">
                                        <label class="text-center cursor-move"> <span
                                                    class="valueColumn">Value {{$key+1}}</span>
                                            <input type="hidden" class="assay-id" name="data[{{$key}}][id]"
                                                   value="{{ $template['id'] }}">
                                        </label>

                                        <!-- all assay units -->
                                        @foreach($units as $keyUnit => $unit)
                                            <span class="pb-10" style="padding: 0">
									@php $valLabel = '' @endphp
                                                @foreach($template['unitValue'] as $uvalue)
                                                    @php
                                                        if($uvalue['unit_id'] === $unit['unit_id'] && !is_null($uvalue['label'])) {
                                                            $valLabel = $uvalue['label'];
                                                        }
                                                    @endphp
                                                @endforeach
									<input tabindex="{{($key + 1) + $keyUnit * count($templates)}}" type="text"
                                           value="{{$valLabel}}" class="form-control"
                                           name="data[{{$key}}][unit][{{$unit['unit_id']}}]">
								</span>
                                        @endforeach

                                        <!-- qualitative -->
                                        @if ($qualitativeExists)
                                            <span class="pt-10" style="border-top: 1px solid; padding: 0">
									<input tabindex="{{($key + 1) + count($templates) * count($units)}}" type="number"
                                           value="{{$valQualitative}}" min="0" step="any"
                                           class="form-control qualitative-unit-input"
                                           name="data[{{$key}}][unit_graph][7]">
								</span>
                                        @endif

                                        <!-- base -->
                                        <span class="pt-10 pb-10 mb-10" style="border-bottom: 1px solid; padding: 0">
									<input tabindex="{{($key + 1) + count($templates) * (count($units) + 1)}}"
                                           type="number" value={{$valBase}} min="0" step="any"
                                           class="form-control base-unit-input"
                                           {{$baseUnit && $baseUnit->id ? '' : 'disabled'}} data-column="{{$key}}"
                                           data-base="{{$baseUnit ? $baseUnit->id : 0}}"
                                           name="data[{{$key}}][unit_graph][{{$baseUnit ? $baseUnit->id : ''}}]">
								</span>

                                        @foreach($unitMasterAssay as $unitMasterUnique)
                                            @php $valAssay = '' @endphp
                                            @foreach($template['unitValue'] as $uvalue)
                                                @php
                                                    if($uvalue['unit_id'] === $unitMasterUnique->id) {
                                                    $valAssay = is_null($uvalue['value_graph']) ? '' : number_format((float)($uvalue['value_graph'] / 100), 6, '.', '');
                                                    }
                                                @endphp
                                            @endforeach

                                            <span class="pb-10" style="padding: 0">
									<input type="number" value="{{$valAssay}}" readonly min="0"
                                           class="form-control second-unit second-unit-{{$key}} second-unit-{{$key . '-' .$unitMasterUnique->id}}"
                                           name="data[{{$key}}][unit_graph][{{$unitMasterUnique->id}}]">
								</span>
                                        @endforeach

                                        <span class="pt-10" style="border-top: 1px solid">
									<input tabindex="{{($key + 1) + count($templates) * (count($units) + 2)}}"
                                           type="checkbox" {{ $template['visible'] ? 'checked' : '' }} value="1"
                                           name="data[{{$key}}][visible]">
								</span>
                                        <span class="pt-15">
									<input tabindex="{{($key + 1) + count($templates) * (count($units) + 3)}}"
                                           type="checkbox" {{ $template['read_only'] ? 'checked' : '' }} value="1"
                                           name="data[{{$key}}][read_only]">
								</span>
                                        <span class="pt-12">
									<select tabindex="{{($key + 1) + count($templates) * (count($units) + 4)}}"
                                            name="data[{{$key}}][description_id]" class="form-control">
										<option value="">Select Description</option>
										@foreach($descriptions as $descId => $desc)
                                            <option {{ $template['description_id']==$descId ? 'selected' : '' }} value="{{ $descId }}">{{ $desc
                      }}
										</option>
                                        @endforeach
									</select>
								</span>
                                        <span>
									<select tabindex="{{($key + 1) + count($templates) * (count($units) + 5)}}"
                                            name="data[{{$key}}][image_id]" class="form-control">
										<option value="">Select Image</option>
										@foreach($images as $imgId => $img)
                                            <option {{ $template['image_id']==$imgId ? 'selected' : '' }} value="{{ $imgId }}">{{ $img }}
										</option>
                                        @endforeach
									</select>
								</span>

                                        <span>
									<input tabindex="{{($key + 1) + count($templates) * (count($units) + 6)}}"
                                           type="color" class="form-control p0" name="data[{{$key}}][background_color]"
                                           value="{{ $template['background_color'] ? $template['background_color'] : '#842e2d' }}">
								</span>

                                        @if ($isPhProductCategory)
                                            <span>
									<input tabindex="{{($key + 1) + count($templates) * (count($units) + 7)}}"
                                           type="color" class="form-control p0"
                                           name="data[{{$key}}][background_color_second]"
                                           value="{{ $template['background_color_second'] ? $template['background_color_second'] : '#FFFFFF' }}">
								</span>
                                            <span>
									<input tabindex="{{($key + 1) + count($templates) * (count($units) + 8)}}"
                                           type="color" class="form-control p0"
                                           name="data[{{$key}}][background_color_third]"
                                           value="{{ $template['background_color_third'] ? $template['background_color_third'] : '#FFFFFF' }}">
								</span>
                                        @endif

                                        <span>
									<input tabindex="{{($key + 1) + count($templates) * (count($units) + 9)}}"
                                           type="color" name="data[{{$key}}][text_color]" class="form-control p0"
                                           value="{{ $template['text_color'] ? $template['text_color'] : '#000000' }}">
								</span>
                                        <span class="d-block text-center"><a data-id="{{ $template->id }}"
                                                                             class="btn btn-md btn-danger delete-column"> <i
                                                        class="fa fa-trash"></i> </a></span>
                                    </div>
                                @endforeach
                                @if($templates->isEmpty())
                                    <div class="valueHtml cursor-move">
                                        <label class="text-center cursor-move"> <span class="valueColumn">Value 1</span>
                                        </label>
                                        @foreach($units as $unit)
                                            <span class="pb-10" style="padding: 0">
									<input type="text" class="form-control" required
                                           name="data[0][unit][{{$unit['id']}}]">
								</span>
                                        @endforeach
                                        @if ($qualitativeExists)
                                            <span class="pt-10" style="border-top: 1px solid; padding: 0">
									<input type="number" min="0" step="any" class="form-control qualitative-unit-input"
                                           name="data[0][unit_graph][7]">
								</span>
                                        @endif

                                        <span class="pt-10 pb-10 mb-10" style="border-bottom: 1px solid; padding: 0">
									<input type="number" min="0" step="any" class="form-control base-unit-input"
                                           {{$baseUnit && $baseUnit->id ? '' : 'disabled'}} data-column="0"
                                           data-base="{{$baseUnit ? $baseUnit->id : 0}}"
                                           name="data[0][unit_graph][{{$baseUnit ? $baseUnit->id : ''}}]">
								</span>

                                        @foreach($unitMasterAssay as $unitMasterUnique)
                                            <span class="pb-10" style="padding: 0">
									<input type="number" readonly min="0"
                                           class="form-control second-unit second-unit-0 second-unit-0-{{$unitMasterUnique->id}}"
                                           name="data[0][unit_graph][{{$unitMasterUnique->id}}]">
								</span>
                                        @endforeach

                                        <span class="pt-10" style="border-top: 1px solid">
									<input type="checkbox" value="1" name="data[0][visible]">
								</span>
                                        <span class="pt-15">
									<input type="checkbox" value="1" name="data[0][read_only]">
								</span>

                                        <span class="pt-12">
									<select name="data[0][description_id]" class="form-control">
										<option value="">Select Description</option>
										@foreach($descriptions as $descId => $desc)
                                            <option value="{{ $descId }}">{{ $desc
                      }}
										</option>
                                        @endforeach
									</select>
								</span>

                                        <span>
									<select name="data[0][image_id]" class="form-control">
										<option value="">Select Image</option>
										@foreach($images as $imgId => $img)
                                            <option value="{{ $imgId }}">{{ $img }}</option>
                                        @endforeach
									</select>
								</span>

                                        <span>
									<input type="color" class="form-control p0" name="data[0][background_color]"
                                           value="#842e2d">
								</span>

                                        @if ($isPhProductCategory)
                                            <span>
									<input type="color" class="form-control p0" name="data[0][background_color_second]"
                                           value="#FFFFFF">
								</span>
                                            <span>
									<input type="color" class="form-control p0" name="data[0][background_color_third]"
                                           value="#FFFFFF">
								</span>
                                        @endif

                                        <span>
									<input type="color" class="form-control p0" name="data[0][text_color]"
                                           value="#000000">
								</span>

                                        <span class="d-block text-center"><a href=""
                                                                             class="btn btn-md btn-danger delete-column"> <i
                                                        class="fa fa-trash"></i> </a></span>
                                    </div>
                                @endif
                            </div>
                            <!-- /.panel-body -->
                        </div>
                        <!-- /.panel -->
                    </div>
                    {{ Form::close() }}
                    <!-- /.col-lg-12 -->
                </div>
                <!-- /.row -->
            </div>

            @include('admin.product.assayTemplate.modal-update-assay-template')
            @endsection
            @section('foot')
                <script>
                    let units = JSON.parse('<?php echo $units; ?>');
                    let images = JSON.parse('<?php echo $images; ?>');
                    let descriptions = JSON.parse('<?php echo $descriptions; ?>');
                    let qualitativeExists = JSON.parse('<?php echo $qualitativeExists ? $qualitativeExists : 0; ?>');
                    let baseUnit = JSON.parse('<?php echo $baseUnit ? $baseUnit : 0 ?>');
                    let unitMasterAssay = JSON.parse('<?php echo $unitMasterAssay ? $unitMasterAssay : '[]' ?>');
                    let isPhProductCategory = JSON.parse('<?php echo $isPhProductCategory ? 1 : 0; ?>');
                </script>
                <script type="text/javascript" src="{{ asset('js/product/assayTemplate/manage.js') }}"></script>
@endsection