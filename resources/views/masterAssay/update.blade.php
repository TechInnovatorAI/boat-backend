@extends('layouts.main')
@section('page')
<div id="page-wrapper">
	<div class="breadcrumb">
		<a href="/dashboard">Home</a> > <a href="/master-assay/list"> Master Assays</a> >
		<a href="{{redirect()->back()->getTargetUrl()}}">Manage</a> >
		<a href="#">Update Master Assay</a>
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
					{{ Form::open(array('url'=>'master-assay/update/'.$data->id,'method'
          =>'post',"class"=>"form-horizontal",'role'=>"form",'id'=>'form'))}}
					<div class="row">
						<div class="col-md-8 mt-1">
							<label> Text ({{$data->language->name}}) </label>
							<input type="text" class="form-control" required value="{{ $data->text }}" name="text">
						</div>
					</div>
					<div class="row">
						<div class="col-md-8 mt-1">
							<label> Description </label>
							<textarea class="form-control" required id="summary-ckeditor" name="description">{{ isset($data_description['text']) ? $data_description['text'] : '' }}</textarea>
						</div>
					</div>
					<div>
						<button type="submit" class="btn w8 btn-md btn-primary mt-3">Update</button>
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
	<script src="{{ asset('js/ckeditor/ckeditor.js') }}"></script>
	<script>
		CKEDITOR.replace('summary-ckeditor');
	</script>
	@endsection
	@section('foot')