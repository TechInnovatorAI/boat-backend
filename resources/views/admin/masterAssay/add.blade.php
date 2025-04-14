@extends('layouts.main')
@section('page')
<link href="{{asset('/css/jquery_upload.style.css')}}" rel="stylesheet">
<script src="{{ asset('dist/sweetalert.js') }}"></script>
<link rel="stylesheet" href="{{ asset('dist/sweetalert.css') }}">
<link href="https://cdn.datatables.net/rowreorder/1.2.8/css/rowReorder.dataTables.min.css" rel="stylesheet" type="text/css" />

<div id="page-wrapper">
	<div class="breadcrumb">
		<a href="/dashboard">Home</a> > <a href="{{redirect()->back()->getTargetUrl()}}"> Master Assay</a> > <a href="#">Add
			Master Assay</a>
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

					{{ Form::open(array('url'=>'master-assay/store','method'
          =>'post',"class"=>"form-horizontal",'role'=>"form",'id'=>'form'))}}
					<div class="row">
						@if(!empty($languageEN))
						<div class="col-md-6 mt-1">
							<label> Master Assay Name ({{$languageEN->name}}) </label>
							<input type="text" class="form-control" required value="{{ isset($input['languageEN'][$languageEN->id]) ? $input['languageEN'][$languageEN->id] : '' }}" name="languageEN[{{$languageEN->id}}]">
						</div>
						@endif
						@foreach($languages as $lId => $language)
						<div class="col-md-6 mt-1">
							<label> Master Assay Name ({{$language}}) </label>
							<input type="text" class="form-control" name="language_id[{{$lId}}]" value="{{ isset($input['language_id'][$lId]) ? $input['language_id'][$lId] : '' }}">
						</div>
						@endforeach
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