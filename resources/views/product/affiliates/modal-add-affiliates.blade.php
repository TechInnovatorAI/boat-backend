<div class="modal fade" id="addAffiliates" role="dialog">
	<div class="modal-dialog">
		<!-- Modal content-->
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal">&times;</button>
				<h4 class="modal-title">Add Affiliate</h4>
			</div>
			{{ Form::open(array('method' => 'post','role'=>"form",'id'=>'affiliateForm')) }}
			<div class="modal-body">
				<div class="alert alert-danger error-msg hidden"></div>

				<div class="form-group">
					<input type="hidden" id="productId" name="product_id" value="{{ $product->id }}">
					<input type="hidden" name="_token" value="{{ csrf_token() }}">

					<div class="row">
						<div class="col-lg-12">
							<div class="col-md-4">
							<label>Affiliate</label>
								<select class="form-control" required name="affiliate_id">
									<option value="">Select Affiliate</option>
									@foreach ($affiliates as $affiliateId => $affiliateName)
									<option value="{{$affiliateId}}">{{$affiliateName}}</option>
									@endforeach
								</select>
							</div>

							<div class="col-md-8">
								<label>URL</label>
								<input type="text" class="form-control" required name="url">
								<div class="help-block with-errors "></div>
							</div>
						</div>
					</div>

					<div class="row">
						<div class="col-lg-12">
							<div class="col-md-8">
								<div id="addAffiliateProductMessage" style="color: red; display: none">Affiliate type already exists</div>
							</div>
						</div>
					</div>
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