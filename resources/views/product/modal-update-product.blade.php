<div class="modal fade" id="editProduct" role="dialog">
	<div class="modal-dialog">
		<!-- Modal content-->
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal">&times;</button>
				<h4 class="modal-title">Edit Product</h4>
			</div>
			{{ Form::open(array('method' => 'post','role'=>"form",'id'=>'editProductForm')) }}
			<div class="modal-body">
				<div class="alert alert-danger error-msg hidden"></div>
				<div class="form-group">
					<label>Product Name</label>
					<input type="text" class="form-control" required name="name" value="{{ $product->name }}">
					<input type="hidden" id="productId" value="{{ $product->id }}">
					<input type="hidden" class="form-control" required name="masterProductId" value="{{ $product->master_product_id }}">
					<div class="help-block with-errors "></div>
				</div>

				<div class="form-group">
					<label>Product Version</label>
					<input type="text" class="form-control" required name="version" value="{{ $product->version }}">
					<div class="help-block with-errors "></div>
				</div>

				<div class="form-group">
					<label>Brand</label>
					<input type="hidden" name="_token" value="{{ csrf_token() }}">
					<select class="form-control" required name="brand_id">
						<option value="">Select Brand</option>
						@foreach ($brands as $brandId => $brandName)
						<option value="{{$brandId}}" {{ $product->brand_id == $brandId ? 'selected' : '' }}>{{$brandName}}</option>
						@endforeach
					</select>
				</div>

				<div class="form-group">
					<label>Product Category</label>
					<input type="hidden" name="_token" value="{{ csrf_token() }}">
					<select class="form-control" required name="product_category_id">
						<option value="">Select Product Category</option>
						@foreach ($product_categories as $pcId => $pcName)
						<option value="{{$pcId}}" {{ $product->product_category_id == $pcId ? 'selected' : '' }}>{{$pcName}}
						</option>
						@endforeach
					</select>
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