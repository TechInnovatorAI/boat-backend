@extends('layouts.main')
@section('page')
<link href="{{asset('/css/jquery_upload.style.css')}}" rel="stylesheet">
<script src="{{ asset('dist/sweetalert.js') }}"></script>
<link rel="stylesheet" href="{{ asset('dist/sweetalert.css') }}">
<link href="https://cdn.datatables.net/rowreorder/1.2.8/css/rowReorder.dataTables.min.css" rel="stylesheet" type="text/css" />

<div id="page-wrapper">
	<div class="breadcrumb">
		<a href="/dashboard">Home</a> > <a href="/products/list">Products</a> > <a href="#">View</a>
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
						<div class="col-md-6" style="display: flex; align-items: center;">
							<h1>Product</h1>
							@if ($currentProductVersion !== $product['id'])
							<a class="btn btn-md btn-success activated" style="margin: 12px 0 0 10px;" data-id="{{$product['id']}}" href="#">Activate {{$product['version']}} version</a>
							@endif

						</div>
					</div>
					<hr>
					<div class="row">
						<div class="col-md-6">
							<div class="row">
								<div class="col-md-6">
									<h2>Meta Data</h2>
								</div>
								<div class="col-md-6 pull-right mt-3">
									@if ($product['approval_status'])
										<a class="btn btn-md btn-primary btn-danger product-unapprove" data-id="{{$product['id']}}">Deprecate</a>
									@else
										<a class="btn btn-md btn-primary btn-success product-approve" data-id="{{$product['id']}}">Approve</a>
										<a href="#" class="btn btn-md btn-primary" data-target='#editProduct' data-toggle="modal"> <i class="fa fa-edit"></i> &nbsp;Edit</a>
									@endif

								</div>
							</div>
							<hr>
							<table class="table borderless">
								<tbody>
									<tr>
										<th>Company:</th>
										<td id="company">{{isset($product['brand']['company']['name']) ? $product['brand']['company']['name'] : ''}}</td>
									</tr>
									<tr>
										<th>Brand:</th>
										<td id="brand">{{isset($product['brand']['name']) ? $product['brand']['name'] : ''}}</td>
									</tr>
									<tr>
										<th>Product:</th>
										<td id="productName">{{$product['name']}}</td>
									</tr>
									<tr>
										<th>Product Category:</th>
										<td id="pc">{{isset($product['product_category']['name']) ? $product['product_category']['name'] :
                      ''}}</td>
									</tr>
									<tr>
										<th>Version:</th>
										<td id="productVersion">{{$product['version']}}</td>
									</tr>

								</tbody>
							</table>
							<!-- <div class="row">
								<div class="col-md-7">
									<h2>App Integration</h2>
								</div>
								<div class="col-md-5 pull-right mt-3">
									@if (!$product['approval_status'])
										<a href="#" class="btn btn-md btn-primary" data-target='#editAppIntegration' data-toggle="modal"><i class="fa fa-edit"></i> &nbsp;Edit</a>
									@endif
								</div>
							</div> -->
							<!-- <hr>
							<table class="table borderless">
								<tbody>
									<tr>
										<th>Source:</th>
										<td>Template</td>
									</tr>
									<tr>
										<th>UI Routing:</th>
										<td>/urine_dipstick</td>
									</tr>
									<tr>
										<th>Integrations:</th>
										<td>na</td>
									</tr>
									<tr>
										<th>WooCommerce:</th>
										<td>#combur5</td>
									</tr>
								</tbody>
							</table> -->
						</div>
						<div class="col-md-6">
							<div class="row">
								<div class="col-md-6">
									<h2>Versions list</h2>
								</div>
								<div class="col-md-6 pull-right mt-3">
									<a href="#" class="btn btn-md btn-primary" data-target='#addProductVersion' data-toggle="modal"> <i class="fa fa-edit"></i> &nbsp;Add new version</a>
								</div>
							</div>
							<hr>
							
							<ul style="margin-top: 10px;">
							@foreach($productVersions as $productVersion)
									<li
									@if ($product['version'] === $productVersion['version'])
									style='font-size: 16px; text-decoration: underline;'
									@else
									style='font-size: 16px;'
									@endif
									>
									<!-- <li {{$currentProductVersion === $productVersion['id'] ? "style='font-size: 16px; text-decoration: underline;'" : ""}}>  -->
									<b
									@if ($product['version'] === $productVersion['version'])
									id="productVersion2"
									@endif
									>{{$productVersion['version']}}</b>
									<a style="font-size: 16px;" href="/product/manage/{{$productVersion['id']}}">Manage</a>
									@if ($currentProductVersion === $productVersion['id'])
									(Current active version)
									@endif
								</li>
							@endforeach
							</ul>
						</div>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="row">
								<div class="col-md-6">
									<h2>Documents</h2>
								</div>
								<div class="col-md-6 pull-right">
									@if (!$product['approval_status'])
										<a href="" class="btn btn-md mt3 btn-primary " data-target='#uploadModel' data-toggle="modal"><i class="fa fa-upload"></i> &nbsp;Upload</a>
									@endif
								</div>
							</div>
							<hr>
							<div class="lh-5">
								<table id="datatableDocuments" class="table borderless {{$product['approval_status'] ? 'product-approved' : 'product-unnaproved'}}">
									<tr>
										<th></th>
									</tr>
								</table>
							</div>
						</div>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="row">
								<div class="col-md-6">
									<h2>Affiliates</h2>
								</div>
								<div class="col-md-6 pull-right">
									@if (!$product['approval_status'])
										<a href="" class="btn btn-md mt3 btn-primary " data-target='#addAffiliates' data-toggle="modal"><i class="fa fa-link"></i> &nbsp;Add affiliates</a>
										@endif
								
									</div>
							</div>
							<hr>
							<div class="lh-5">
								<table id="datatableAffiliatesDocuments" class="table borderless {{$product['approval_status'] ? 'product-approved' : 'product-unnaproved'}}">
									<tr>
										<th>Affiliate</th>
										<th>Url</th>
										<th>Action</th>
									</tr>
								</table>
							</div>
						</div>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="row">
								<div class="col-md-6">
									<h2>Master Assay:</h2>
								</div>
								<div class="col-md-6 pull-right mt-3">
									@if (!$product['approval_status'])
										<a href="#" class="btn btn-md btn-primary" data-target='#addDataType' data-toggle="modal"><i class="fa fa-plus"></i> &nbsp;Add</a>
										<!-- <a href="#" class="btn btn-md btn-primary"><i class="fa fa-eye"></i> &nbsp;Preview</a> -->
									@endif
								</div>
							</div>
							<hr>
							<div class="kt-iconbox__content hide" id="trf">

							</div>
							<table class="table masterAssayTable {{$product['approval_status'] ? 'product-approved' : 'product-unnaproved'}}" id="datatableDataType"></table>
						</div>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="form-group">
								<br><br>
								<label>Action log</label>
								<hr><br>
								@if (count($logs) > 0)
								<div>
									@foreach ($logs as $key => $input)
										<div><b>{{$input->created_at}}</b> - {{$input->details}} by <b>{{isset($input->user->first_name) ? $input->user->first_name . ' ' . $input->user->last_name : 'Richard Koch'}}</b></div>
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
</div>
<input type="hidden" name="_token" value="{{ csrf_token() }}" id="csrf_id">
@include('product/edit-app-integration')
@include('product/modal-add-product-version')
@include('product.modal-update-product')
@include('product.assayTemplate.modal-add-assay-template')
@include('product.document.modal-add-documents')
@include('product.affiliates.modal-add-affiliates')
<script>
	let count = {{ $count }};
</script>
<script type="text/javascript" src="{{ asset('js/product/manage.js') }}" productApproved="{{$product['approval_status']}}"></script>
@endsection
@section('foot')
<script type="text/javascript" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/rowreorder/1.2.8/js/dataTables.rowReorder.min.js"></script>
@endsection