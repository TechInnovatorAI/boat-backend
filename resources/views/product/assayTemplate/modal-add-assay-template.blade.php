<div class="modal fade" id="addDataType" role="dialog">
	<div class="modal-dialog">
		<!-- Modal content-->
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal">&times;</button>
				<h4 class="modal-title">Add Master Assay</h4>
			</div>
			{{ Form::open(array('method' => 'post','role'=>"form",'id'=>'formDataType')) }}
			<div class="modal-body">
				<div class="alert alert-danger error-msg hidden"></div>
				<div class="form-group">
					<label>Master Assay</label>
					<input type="hidden" name="_token" value="{{ csrf_token() }}">
					<input type="hidden" name="product_id" value="{{ $product['id'] }}">
					<select class="form-control" required name="master_assay_id">
						<option value="">Select Master Assay</option>
						@foreach ($master_assays as $maID => $maName)
						<option value="{{$maID}}">{{$maName}}</option>
						@endforeach
					</select>
					<div class="help-block with-errors "></div>
				</div>

				<div class="form-group">
					<label>Assay Label</label>
					<input type="text" class="form-control" required name="assay_label" value="">
					<div class="help-block with-errors "></div>
				</div>
				<div class="form-group uom">
					<label>UOM</label>
					<select class="form-control" required name="uom[]">
						<option value="">Select UOM</option>
						@foreach ($units as $unitId => $unitName)
						<option value="{{$unitId}}">{{$unitName}}</option>
						@endforeach
					</select>
					<div class="help-block with-errors "></div>
				</div>
				<div class="div-uom"></div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-md btn-primary pull-left add-uom"> <i class="fa fa-plus"></i> Add UOM</button>
				<button type="button" class="btn btn-md btn-default" data-dismiss="modal">Close</button>
				<button type="submit" class="btn btn-md btn-primary">Save</button>
			</div>
			{{ Form::close() }}
		</div>
	</div>
</div>