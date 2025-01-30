@extends('layouts.main')
@section('page')
<link href="{{asset('/css/jquery_upload.style.css')}}" rel="stylesheet">
<script src="{{ asset('dist/sweetalert.js') }}"></script>
<link rel="stylesheet" href="{{ asset('dist/sweetalert.css') }}">
<link href="https://cdn.datatables.net/rowreorder/1.2.8/css/rowReorder.dataTables.min.css" rel="stylesheet" type="text/css" />

@php
switch ($admin['role']) {
case 0:
$userRole = 'Global Admin';
break;
case 1:
$userRole = 'Admin';
break;
case 2:
$userRole = 'Editor';
break;
case 3:
$userRole = 'Viewer';
break;
default:
$userRole = 'No role';
break;
}
@endphp
<div id="page-wrapper">
	<div class="breadcrumb">
		<a href="/dashboard">Home</a> > <a href="/admins/list">Admins</a> > <a href="#">View</a>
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
						<div class="col-md-5">
							<div>
								<div class="row">
									<div class="col-md-6">
										<h2>Details</h2>
									</div>
									<div class="col-md-6 pull-right mt-3">
										<a href="#" class="btn btn-md btn-primary" data-target='#editAdmin' data-toggle="modal"> <i class="fa fa-edit"></i> &nbsp;Edit</a>
									</div>
								</div>
							</div>
							<hr>
							<table class="table borderless">
								<tbody>
									<tr>
										<th>First Name:</th>
										<td id="firstName">{{$admin['first_name']}}</td>
									</tr>
									<tr>
										<th>Last Name:</th>
										<td id="lastName">{{$admin['last_name']}}</td>
									</tr>
									<tr>
										<th>Email:</th>
										<td id="email">{{$admin['email']}}</td>
									</tr>
									<tr>
										<th>Password:</th>
										<td id="password">•••••••••••••••••••••</td>
									</tr>
									<tr>
										<th>Country:</th>
										<td id="country">{{$admin['get_country'] ? $admin['get_country']['name'] : '-'}}</td>
									</tr>
									<tr>
										<th>Role:</th>
										<td id="role">{{$userRole}}</td>
									</tr>
									<tr>
										<th>Status:</th>
										<td id="status">{{$admin['status'] ? 'Active' : 'Inactive'}}</td>
									</tr>
								</tbody>
							</table>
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
	@include('admin.modal-update-admin')
	<script type="text/javascript" src="{{ asset('js/admin/manage.js') }}" countries="{{$countries}}"></script>
	@endsection
	@section('foot')
	@endsection