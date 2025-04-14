@extends('layouts.main')
@section('page')
<div id="page-wrapper">
	<div class="breadcrumb">
		<a href="/dashboard">Home</a> > <a href="/consent/list">Consents List</a> > <a href="#">Add consent</a>
	</div>
	<!-- /.row -->
	<div class="row">
		<div class="col-lg-12">
			<div class="panel panel-default">
				<div class="panel-body">
					<x-auth-session-status class="mb-4" :status="session('status')" />

					<!-- Validation Errors -->
					<x-auth-validation-errors class="mb-4" :errors="$errors" />
					<div class="row">
						<div class="col-md-12">
							<div class="row">
								<div class="col-md-6">
									<h1>Add consent</h1>
								</div>
							</div>
							<hr>

							<div class="row">
								<div class="col-md-12">
									{{ Form::open(array('method' => 'post','role'=>"form",'id'=>'form')) }}
									<div class="modal-body">
										<div class="alert alert-danger error-msg hidden"></div>

										<div class="form-group">
											<label>Type</label>
											<select class="form-control" name="type">
												<option value="terms">Terms and Conditions</option>
												<option value="privacy">Privacy Policy</option>
												<option value="marketing">Marketing</option>
											</select>
											<div class="help-block with-errors "></div>
										</div>

										<div class="form-group">
											<label>Version</label>
											<input type="text" class="form-control" required name="version" value="">
											<div class="help-block with-errors "></div>
										</div>

										<div class="form-group">
											<label>Language</label>
											<select class="form-control" name="language">
												@foreach ($languages as $key => $input)
												<option value="{{$input->id}}">{{$input->name}}</option>
												@endforeach
											</select>
											<div class="help-block with-errors "></div>
										</div>

										<div class="form-group">
											<label>Text</label>
											<textarea class="form-control" id="summary-ckeditor" name="text"></textarea>
											<div class="help-block with-errors "></div>
										</div>

										<div class="modal-footer">
											<a href="{{redirect()->back()->getTargetUrl()}}" class="btn w8 btn-md btn-default">Cancel</a>
											<button type="submit" class="btn btn-md btn-primary">Submit</button>
										</div>
										{{ Form::close() }}
									</div>


								</div>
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
<script type="text/javascript" src="{{ asset('js/consent/list.js') }}"></script>
<script src="{{ asset('js/ckeditor/ckeditor.js') }}"></script>
<script>
	CKEDITOR.replace('summary-ckeditor');
</script>
@endsection
@section('foot')
@endsection