@extends('layouts.main')
@section('page')
<div id="page-wrapper">
	<div class="breadcrumb">
		<a href="/dashboard">Home</a> > <a href="/diagnoses-illness/list"> Diagnoses Illness</a> >
		<a href="{{redirect()->back()->getTargetUrl()}}">Manage</a> >
		<a href="#">Update Diagnoses Illness</a>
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
					{{ Form::open(array('url'=>'diagnoses-illness/update/'.$data->id,'method'
          =>'post',"class"=>"form-horizontal",'role'=>"form",'id'=>'form'))}}
					<div class="row">
						<div class="col-md-6 mt-1">
							<label> Text ({{$data->language->name}}) </label>
							<input type="text" class="form-control" required value="{{ $data->text }}" name="text">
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
	@endsection
	@section('foot')