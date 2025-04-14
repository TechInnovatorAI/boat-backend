@extends('layouts.main')
@section('page')
<style>
	table {

	}
	td, th {
		padding: 7px;
    border: 1px solid #d3d3d3;
	}
	th {
		border: 1px solid #d3d3d3;
	}
	tr {
		background-color: #f1f1f1;
	}
	tr:nth-child(odd) {
		background-color: #dfdfdf;
	}
	tr:first-child {
		background-color: white;
	}
	.sub-title-h5 {
		display: flex;
	}
	.sub-title {
		width: 180px;
		min-width: 180px;
	}
</style>
<input type="hidden" name="_token" value="{{ csrf_token() }}" id="csrf_id">
<div id="page-wrapper">
	<div class="breadcrumb">
		<a href="/dashboard">Home</a> > <a href="/user-subscriptions/list">User Subscriptions</a> > <a href="#">Manage</a>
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
						<div class="col-md-12">
							<div class="row">
								<div class="col-md-12">
									<h3>User Subscription</h3>
								</div>
							</div>
							<hr>
							<div class="row">
								<div class="col-md-12">
									<h5 class="sub-title-h5"><div class="sub-title">User:</div> {{ 
										$userSubscription->user_id ? 
											($userSubscription->user->first_name || $userSubscription->user->last_name ? $userSubscription->user->first_name . ' ' . $userSubscription->user->last_name : $userSubscription->user_id)		
											: '-' }}</h5>
									<h5 class="sub-title-h5"><div class="sub-title">Product:</div> {{ $userSubscription->product_id ?? '-' }}</h5>
									<h5 class="sub-title-h5"><div class="sub-title">Original Transaction Id:</div> {{ $userSubscription->original_transaction_id ?? '-' }}</h5>
									<h5 class="sub-title-h5"><div class="sub-title">Device Type:</div> {{ $userSubscription->device_type ?? '-' }}</h5>
									<h5 class="sub-title-h5"><div class="sub-title">Auto Renew:</div> {{ $userSubscription->auto_renew ? 'True' : 'False' }}</h5>
									<h5 class="sub-title-h5"><div class="sub-title">Ends At:</div> {{ date("d/m/Y H:i:s", $userSubscription->ends_at / 1000) ?? '-' }}</h5>
									<h5 class="sub-title-h5"><div class="sub-title">Status:</div> {{ $userSubscription->status ? 'Active' : 'Inactive' }}</h5>
								</div>
							</div>

							<hr>

							<h4>Events</h4>
							<table style="width: 100%">
								<tr>
									<th>Type</th>
									<th>Price</th>
									<th>Currency</th>
									<th>Created at</th>
								</tr>

								@foreach ($subscriptionsHistory as $subscriptionHistoryItem)
								<tr>
									<td>{{ $subscriptionHistoryItem->type }}</td>
									<td>{{ $subscriptionHistoryItem->price }}</td>
									<td>{{ $subscriptionHistoryItem->currency }}</td>
									<td>{{ $subscriptionHistoryItem->created_at }}</td>
								</tr>
								@endforeach

							</table>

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

@endsection
@section('foot')
<!-- <script type="text/javascript" src="{{ asset('js/brand/manage.js') }}"></script> -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.form/4.2.2/jquery.form.min.js"></script>

@endsection