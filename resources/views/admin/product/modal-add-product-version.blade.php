<div class="modal fade" id="addProductVersion" role="dialog">
	<div class="modal-dialog">
		<!-- Modal content-->
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal">&times;</button>
				<h4 class="modal-title">Add Product Version</h4>
			</div>
			{{ Form::open(array('method' => 'post','role'=>"form",'id'=>'productVersionForm')) }}
			<div class="modal-body">
				<div class="alert alert-danger error-msg hidden"></div>

				<!-- <div class="form-group"> -->
					<!-- <label>Brand</label> -->
					<!-- <input type="hidden" id="masterProductId" name="master_product_id" value="{{ $product->master_product_id }}">
					<input type="hidden" name="_token" value="{{ csrf_token() }}">
					<input type="hidden" name="brand_id" value="{{ $product->brand_id }}"> -->

					<!-- <select class="form-control" required name="brand_id">
						<option value="">Select Brand</option>
						@foreach ($brands as $brandId => $brandName)
						<option {{ $product->brand_id === $brandId ? 'selected' : '' }} value="{{$brandId}}">{{$brandName}}</option>
						@endforeach
					</select> -->
				<!-- </div> -->

				<div class="form-group">
					<input type="hidden" id="masterProductId" name="master_product_id" value="{{ $product->master_product_id }}">
					<input type="hidden" name="_token" value="{{ csrf_token() }}">
					<input type="hidden" name="brand_id" value="{{ $product->brand_id }}">
					<input type="hidden" name="product_category_id" value="{{ $product->product_category_id }}">

					<label>Product Name</label>
					<input type="text" class="form-control" required name="name" value="{{$product['name']}}">
					<div class="help-block with-errors "></div>
				</div>

				<div class="form-group">
					<label>Product Version</label>
					<input type="text" disabled class="form-control" required value="{{ $productVersionsLast->version + 1 }}">
					<input type="hidden" class="form-control" required name="version" value="{{ $productVersionsLast->version + 1 }}">
					<div class="help-block with-errors "></div>
				</div>

				<!-- <div class="form-group">
					<label>Product Category</label>
					<select class="form-control" required name="product_category_id">
						<option value="">Select Product Category</option>
						@foreach ($product_categories as $pcId => $pcName)
						<option {{ $product->product_category_id === $pcId ? 'selected' : '' }} value="{{$pcId}}">{{$pcName}}</option>
						@endforeach
					</select>
				</div> -->

				<!-- <div class="form-group">
					<label>Product Category</label>
					<input disabled type="text" class="form-control" required name="productCategory" value="{{isset($product['product_category']['name']) ? $product['product_category']['name'] : ''}}">
					<div class="help-block with-errors "></div>
				</div> -->

				<hr style="margin-bottom: 10px;">

				<div class="form-group">
					<label>Clone product template</label>
					<select class="form-control" name="clone_id">
						<option value="">No clone</option>
						@foreach ($allProducts as $productId => $productData)
						<option {{ $product->id === $productData->id ? 'selected' : '' }} value="{{$productData->id}}">{{$productData->name}} ({{$productData->brand->name}}) - {{$productData->version}}</option>
						@endforeach
					</select>
				</div>

			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-md btn-default" data-dismiss="modal">Close</button>
				<button type="submit" class="btn btn-md btn-primary">Submit</button>
			</div>
			{{ Form::close() }}
		</div>

	</div>
</div>