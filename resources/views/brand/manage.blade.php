@extends('layouts.main')
@section('page')
<input type="hidden" name="_token" value="{{ csrf_token() }}" id="csrf_id">
<div id="page-wrapper">
	<div class="breadcrumb">
		<a href="/dashboard">Home</a> > <a href="/brands/list">Brands</a> > <a href="#">Manage</a>
	</div>
	<!-- /.row -->
	<div class="row">
		<div class="col-lg-12">
			<x-auth-session-status class="mb-4" :status="session('status')" />
			<!-- Validation Errors -->
			<x-auth-validation-errors class="mb-4" :errors="$errors" />
			<div class="panel panel-default">
				<div class="panel-body">
					<div class="row">
						<div class="col-md-8">
							<div class="row">
								<div class="col-md-6">
									<h1>Brand</h1>
								</div>
							</div>
							<div>
								<div class="row">
									<div class="col-md-6">
										<h2>Details</h2>
									</div>
									<div class="col-md-6 pull-right mt-3">
										@if ($brand['approval_status'])
											<a class="btn btn-md btn-primary btn-danger brand-unapprove" data-id="{{$brand['id']}}">Deprecate</a>
										@else
										<a class="btn btn-md btn-primary btn-success brand-approve" data-id="{{$brand['id']}}">Approve</a>
										@endif
										<a href="#" class="btn btn-md btn-custom btn-primary" data-target='#editBrand' data-toggle="modal">
											<i class="fa fa-edit"></i> &nbsp;Edit</a>
									</div>
								</div>
							</div>
							<hr>
							<table class="table borderless">
								<tbody>
									<tr>
										<th>Company Name:</th>
										<td id="companyName"> {{isset($brand['company']['name']) ? $brand['company']['name'] : ''}} </td>
									</tr>
									<tr>
										<th>Brand:</th>
										<td id="brand">{{isset($brand['name']) ? $brand['name'] : ''}}</td>
									</tr>
									<tr>
										<th>Description:</th>
										<td id="description">{{$brand['description']}}</td>
									</tr>
									<tr>
										<th>Website Link :</th>
										<td id="url"> <a href="{{$brand['url']}}" target="_blank">{{substr($brand['url'], 0, 25)}}...</a>
										</td>
									</tr>
									<tr>
										<th>Status :</th>
										<td> {{$brand['approval_status']==1 ? 'Approved' : 'Pending Approval'}}</td>
									</tr>
								</tbody>
							</table>
							<div>
								<div class="row">
									<div class="col-md-6">
										<h2>Product List</h2>
									</div>
								</div>
							</div>
							<hr>
							<table class="table borderless" id="adminTable">
								<thead>
									<tr>
										<th>Product Name</th>
										<th>Status</th>
									</tr>
								</thead>
							</table>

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
<div class="modal fade" id="editBrand" role="dialog">
	<div class="modal-dialog">
		<!-- Modal content-->
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal">&times;</button>
				<h4 class="modal-title">Edit Brand</h4>
			</div>
			{{ Form::open(array('method' => 'post','role'=>"form",'id'=>'form')) }}
			<div class="modal-body">
				<div class="alert alert-danger error-msg hidden">

				</div>
				<div class="form-group">
					<label>Company</label>
					<input type="hidden" name="_token" value="{{ csrf_token() }}">
					<select class="form-control" required name="company_id">
						<option value="">Select Company</option>
						@foreach($companies as $companyId => $company)
						<option value="{{$companyId}}" {{ $companyId==$brand['company_id'] ? 'selected' : '' }}>{{$company}}
						</option>
						@endforeach
					</select>
					<div class="help-block with-errors "></div>
				</div>
				<input type="hidden" name="_token" value="{{ csrf_token() }}">
				<input type="hidden" name="brand_id" id="brandId" value="{{ $brand['id'] }}">
				<div class="form-group">
					<label>Brand Name</label>
					<input type="text" class="form-control" required name="name" value="{{ $brand['name'] }}">
					<div class="help-block with-errors "></div>
				</div>
				<div class="form-group">
					<label>Brand Description</label>
					<textarea name="description" class="form-control" rows="4">{{ $brand['description'] }}</textarea>
					<div class="help-block with-errors "></div>
				</div>
				<div class="form-group">
					<label>Website Link</label>
					<input type="text" class="form-control" name="url" value="{{ $brand['url'] }}">
					<div class="help-block with-errors "></div>
				</div>

			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-md btn-default" data-dismiss="modal">Close</button>
				<button type="submit" class="btn btn-md btn-primary">Update</button>
			</div>
			{{ Form::close() }}
		</div>
	</div>
</div>
@endsection
@section('foot')
<script type="text/javascript" src="{{ asset('js/brand/manage.js') }}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.form/4.2.2/jquery.form.min.js"></script>

@endsection