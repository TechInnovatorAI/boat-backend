@extends('layouts.main')
@section('page')

<div id="page-wrapper">
	<div class="row">
		<div class="col-lg-12">
			<h1 class="page-header"></h1>
		</div>
	</div>
	<div class="row">
		<div class="col-lg-12">
			<x-auth-session-status class="mb-4" :status="session('status')" />

			<!-- Validation Errors -->
			<x-auth-validation-errors class="mb-4" :errors="$errors" />
			<div class="panel panel-default">
				<div class="panel-heading">
					<b>Unit of Measure Conversions</b>
					<a class="btn btn-sm btn-primary" data-toggle="modal" data-target="#addUnitConversion"> <i class="fa fa-plus"></i>
						&nbsp;Add Unit of Measure Conversion</a>
				</div>
				<input type="hidden" name="_token" value="{{ csrf_token() }}" id="csrf_id">
				<!-- /.panel-heading -->
				<div class="panel-body">
					<x-auth-validation-errors class="mb-4" :errors="$errors" />
					<div>
						<table class="table table-striped table-bordered table-hover" id="adminTable">
							<thead>
								<tr>
									<th>Id</th>
									<th>UOM From</th>
									<th>Conversion Factor</th>
									<th>UOM To</th>
									<th>Approval</th>
									<th>Action</th>
								</tr>
							</thead>
						</table>
					</div>
				</div>
				<!-- /.panel-body -->
			</div>
			<!-- /.panel -->
		</div>
		<!-- /.col-lg-12 -->
	</div>
</div>
@include('unit-conversion/modal-add-unit-conversion')
<input type="hidden" name="_token" id="csrf_id" value="{{ csrf_token() }}">
<script src="{{asset('js/unit-conversion/list.js')}}"></script>
@endsection
@section('foot')
@endsection