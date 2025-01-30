@extends('layouts.main')
@section('page')
<link href="{{asset('/css/jquery_upload.style.css')}}" rel="stylesheet">
<script src="{{ asset('dist/sweetalert.js') }}"></script>
<link rel="stylesheet" href="{{ asset('dist/sweetalert.css') }}">
<link href="https://cdn.datatables.net/rowreorder/1.2.8/css/rowReorder.dataTables.min.css" rel="stylesheet" type="text/css" />

<div id="page-wrapper">
	<div class="breadcrumb">
		<a href="/dashboard">Home</a> > <a href="{{redirect()->back()->getTargetUrl()}}"> Diagnoses Illness</a> > <a href="#">Add
			Diagnoses Illness</a>
	</div>
	<!-- /.row -->
	<div class="row">
		<div class="col-lg-12">
			<div class="panel panel-default">
				<div class="panel-body">
					<x-auth-session-status class="mb-4" :status="session('status')" />

					<!-- Validation Errors -->
					<x-auth-validation-errors class="mb-4" :errors="$errors" />

					@if (isset($error) && !empty($error))
					<div>
						<div class="alert alert-danger">
							<ul>
								<li>{{ $error }}</li>
							</ul>
						</div>
					</div>
					@endif

					{{ Form::open(array('url'=>'diagnoses-illness/store','method'
          =>'post',"class"=>"form-horizontal",'role'=>"form",'id'=>'form'))}}
					<div class="row">
						<div class="col-md-12">
							<div class="panel-body">
								<div class="form-group">
									<label>Type</label>
									<select class="form-control" name="type">
										<option value="condition">Condition</option>
										<option value="symptom">Symptom</option>
									</select>
									<div class="help-block with-errors "></div>
								</div>

								<div class="form-group">
									<label>Status</label>
									<select class="form-control" name="status">
										<option value="0">Inactive</option>
										<option value="1" selected>Active</option>
									</select>
									<div class="help-block with-errors "></div>
								</div>

								<div class="form-group">
									<label>ICD 11 Code</label>
									<input type="text" class="form-control" required name="icdCode">
									<div class="help-block with-errors "></div>
								</div>

								<div class="form-group">
									<label>ICD 10 Code</label>
									<input type="text" class="form-control" required name="icd10Code">
									<div class="help-block with-errors "></div>
								</div>

								<div class="row">
									<div class="col-md-6">
										<div class="form-group">
											@if(!empty($languageEN))
											<label> Diagnoses Illness Name ({{$languageEN->name}}) </label>
											<input type="text" class="form-control" required value="{{ isset($input['languageEN'][$languageEN->id]) ? $input['languageEN'][$languageEN->id] : '' }}" name="languageEN[{{$languageEN->id}}]">
											<div class="help-block with-errors "></div>
											@endif
											@foreach($languages as $lId => $language)
											<label> Diagnoses Illness Name ({{$language}}) </label>
											<input type="text" class="form-control" name="language_id[{{$lId}}]" value="{{ isset($input['language_id'][$lId]) ? $input['language_id'][$lId] : '' }}">
											@endforeach
										</div>
									</div>
								</div>

							</div>
						</div>
					</div>
					<div>
						<button type="submit" class="btn w8 btn-md btn-primary mt-3">Save</button>
						<a href="{{redirect()->back()->getTargetUrl()}}" class="btn w8 btn-md btn-default mt-3">Cancel</a>
					</div>
					{{ Form::close() }}
					<!-- /.row (nested) -->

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