@extends('layouts.main')
@section('page')
<div id="page-wrapper">
	<div>
		<div class="row">
			<div class="col-lg-12">
				<h1 class="page-header v-hidden"></h1>
			</div>
			<!-- /.col-lg-12 -->
		</div>
		<!-- /.row -->
		<div class="row">
			<div class="col-lg-12">
				<div class="panel panel-default">
					<div class="panel-heading">
						Consents
						<a class="btn btn-sm btn-primary" href="/consent/store"> <i class="fa fa-plus"></i>
							&nbsp;Add consent</a>
					</div>
					<!-- /.panel-heading -->
					<div class="panel-body">
						<x-auth-session-status class="mb-4" :status="session('status')" />

						<!-- Validation Errors -->
						<x-auth-validation-errors class="mb-4" :errors="$errors" />
						<div>
							<table class="table table-striped table-bordered table-hover" id="adminTable">
								<thead>
									<tr>
										<th>Id</th>
										<th>Text</th>
										<th>Type</th>
										<th>Version</th>
										<th>Language</th>
										<th>Status</th>
										<th>Approved by</th>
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
</div>
<input type="hidden" name="_token" id="csrf_id" value="{{ csrf_token() }}">
<script type="text/javascript" src="{{ asset('js/consent/list.js') }}"></script>
@endsection
@section('foot')
@endsection