<div class="modal fade" id="addProduct" role="dialog">
	<div class="modal-dialog">
		<!-- Modal content-->
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal">&times;</button>
				<h4 class="modal-title">Add Product</h4>
			</div>
			{{ Form::open(array('method' => 'post','role'=>"form",'id'=>'form')) }}
			<div class="modal-body">
				<div class="alert alert-danger error-msg hidden"></div>

				<div class="form-group">
					<label>Product Name</label>
					<input type="text" class="form-control" required name="name" value="">
					<div class="help-block with-errors "></div>
				</div>

				<div class="form-group">
					<label>Product Version</label>
					<input disabled type="text" class="form-control" name="version" value="1">
					<input type="hidden" type="text" class="form-control" required name="version" value="1">
					<div class="help-block with-errors "></div>
				</div>

				<div class="form-group">
					<label>Product Category</label>
					<input type="hidden" name="_token" value="{{ csrf_token() }}">
					<select class="form-control" required name="product_category_id">
						<option value="">Select Product Category</option>
						@foreach ($product_categories as $pcId => $pcName)
						<option value="{{$pcId}}">{{$pcName}}</option>
						@endforeach
					</select>
				</div>

				<div class="form-group">
					<label>Brand</label>
					<input type="hidden" name="_token" value="{{ csrf_token() }}">
					<select class="form-control" required name="brand_id">
						<option value="">Select Brand</option>
						@foreach ($brands as $brandId => $brandName)
						<option value="{{$brandId}}">{{$brandName}}</option>
						@endforeach
					</select>
				</div>

				<hr style="margin-bottom: 10px;">

			<div class="form-group">
				<label>Clone product template</label>
				<select class="form-control" name="clone_id">
					<option value="">No clone</option>
					@foreach ($allProducts as $productId => $productData)
					<option value="{{$productData->id}}">{{$productData->name}} ({{$productData->brand->name}}) - {{$productData->version}}</option>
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