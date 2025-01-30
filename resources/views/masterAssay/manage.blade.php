@extends('layouts.main')
@section('page')

<div id="page-wrapper">
	<div class="breadcrumb">
		<a href="/dashboard">Home</a> > <a href="/master-assay/list"> Master Assays</a> > <a href="#">Manage</a>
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
					<div class="row">
						<div class="col-md-8">
							<div>
								<div class="row">
									<div class="col-md-6">
										<h2>Meta Data</h2>
									</div>
									<div class="col-md-6 pull-right mt-3">
											@if ($master['approval_status'])
												<a class="btn btn-md btn-primary btn-danger master-assay-unapprove" data-id="{{$master['id']}}">Deprecate</a>
											@else
											<a class="btn btn-md btn-primary btn-success master-assay-approve" data-id="{{$master['id']}}">Approve</a>
											@endif
									</div>
								</div>
							</div>
							<hr>
							<table class="table borderless">
								<tbody>
									@if(!empty($languageEN))
									<tr>
										<th>{{$languageEN->name}}:</th>
										<td>{{ isset($data_en['text']) ? $data_en['text'] : '' }}</td>
										<td class="text-right">
											<a href="/master-assay/update/{{$data_en->id}}" class="btn btn-md btn-primary"> <i class="fa fa-edit"></i> &nbsp; Edit </a>
										</td>
									</tr>
									<tr>
										<th></th>
										<td>{{ isset($data_en_description['text']) ? strip_tags($data_en_description['text']) : '' }}</td>
										<td></td>
									</tr>
									@endif
									@foreach($languages as $lId => $language)
									<tr style="border-top: 1px solid gray">
										<th>{{$language}}:</th>
										<td>{{ isset($data_text[$lId]) ? $data_text[$lId] : '' }}</td>
										<td class="text-right">
											<a href="/master-assay/update/{{$data_id[$lId]}}" class="btn btn-md btn-primary"> <i class="fa fa-edit"></i> &nbsp; Edit </a>
										</td>
									</tr>
									<tr>
										<th></th>
										<td>{{ isset($data_text_description[$lId]) ? strip_tags($data_text_description[$lId]) : '' }}</td>
										<td></td>
									</tr>
									@endforeach
								</tbody>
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
				<!-- /.panel -->
			</div>
			<!-- /.col-lg-12 -->
		</div>
		<!-- /.row -->
	</div>
	<input type="hidden" name="_token" value="{{ csrf_token() }}" id="csrf_id">
	<script type="text/javascript" src="{{ asset('js/masterAssay/manage.js') }}"></script>
	@endsection
	@section('foot')