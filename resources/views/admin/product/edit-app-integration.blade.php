<div class="modal fade" id="editAppIntegration" role="dialog">
	<div class="modal-dialog">
		<!-- Modal content-->
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal">&times;</button>
				<h4 class="modal-title">Edit App Integrations</h4>
			</div>
			{{ Form::open(array('method' => 'post','role'=>"form",'id'=>'form')) }}
			<div class="modal-body">
				<div class="alert alert-danger error-msg hidden">

				</div>
				<input type="hidden" name="_token" value="{{ csrf_token() }}">
				<input type="hidden" name="product_id" value="{{ $product['id'] }}">

				<div class="form-group">
					<label>Source</label>
					<input type="text" disabled class="form-control" required name="source" value="Template">
					<div class="help-block with-errors "></div>
				</div>

				<div class="form-group">
					<label>UI Routing</label>
					<input type="text" disabled class="form-control" required name="ui_routing" value="/urine_dipstick">
					<div class="help-block with-errors "></div>
				</div>

				<div class="form-group">
					<label>Integrations</label>
					<input type="text" disabled class="form-control" required name="integrations" value="na">
					<div class="help-block with-errors "></div>
				</div>

				<div class="form-group">
					<label>WooCommerce</label>
					<input type="text" disabled class="form-control" required name="woocommerce" value="#combur5">
					<div class="help-block with-errors "></div>
				</div>

			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-md btn-default" data-dismiss="modal">Close</button>
				<button type="submit" disabled class="btn btn-md btn-primary">Update</button>
			</div>
			{{ Form::close() }}
		</div>

	</div>
</div>