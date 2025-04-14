@extends('layouts.main')
@section('page')
<div id="page-wrapper">
	<div class="breadcrumb">
		<a href="/dashboard">Home</a> > <a href="/consent/list">Consents List</a> > <a href="#">View consent</a>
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
								<div class="col-md-12" style="margin-bottom: 8px">
									<h2 style="display: inline">View consent</h2>

									@if (!$consentReleased)
									<a style="float:right" href="/consent/update/{{$consentId}}" class="btn btn-md btn-primary"> <i class="fa fa-gear"></i>&nbsp; Manage</a>
									@endif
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
											<select disabled class="form-control" name="type">
												<option value="terms" {{$consent->type === "terms" ? 'selected' : ''}}>Terms and Conditions</option>
												<option value="privacy" {{$consent->type === "privacy" ? 'selected' : ''}}>Privacy Policy</option>
												<option value="marketing" {{$consent->type === "marketing" ? 'selected' : ''}}>Marketing</option>
											</select>
											<div class="help-block with-errors "></div>
										</div>

										<div class="form-group">
											<label>Version</label>
											<input disabled type="text" class="form-control" required name="version" value="{{$consent->version}}">
											<input type="hidden" id="consentId" value="{{$consent->id}}">
											<div class="help-block with-errors "></div>
										</div>

										<div class="form-group">
											<label>Language</label>
											<select disabled class="form-control" name="language">
												@foreach ($languages as $key => $input)
												<option value="{{$input->id}}" {{$input->id === $language ? 'selected' : ''}}>{{$input->name}}</option>
												@endforeach
											</select>
											<div class="help-block with-errors "></div>
										</div>

										<div class="form-group">
											<label>Text</label>
											<hr><br>
											<div>{!! html_entity_decode($consent->text) !!}</div>
											<div class="help-block with-errors "></div>
										</div>

										<div class="form-group">
											<label>Action log</label>
											<hr><br>
											@if (count($logs) > 0)
											<div>
												@foreach ($logs as $key => $input)
													<div><b>{{$input->created_at}}</b> - {{$input->details}} by <b>{{$input->user->first_name}} {{$input->user->last_name}}</b></div>
												@endforeach
											</div>
											@else
											<div>No logs</div>
											@endif
										</div>

									</div>
									<div class="modal-footer">
										<a href="{{redirect()->back()->getTargetUrl()}}" class="btn w8 btn-md btn-default">Back</a>
									</div>
									{{ Form::close() }}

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
@endsection
@section('foot')
@endsection