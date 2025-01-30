<div class="modal fade" id="addUnitConversion" role="dialog">
	<div class="modal-dialog">
		<!-- Modal content-->
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal">&times;</button>
				<h4 class="modal-title">Add Unit of Measure Conversion</h4>
			</div>
			{{ Form::open(array('method' => 'post','role'=>"form",'id'=>'form')) }}
			<div class="modal-body">
				<div class="alert alert-danger error-msg hidden"></div>

				<div class="form-group">
					<label>UOM From</label>
					<select class="form-control" name="unit_id_from">
						@foreach ($units as $key => $input)
						<option value="{{$input->id}}">{{$input->name}}</option>
						@endforeach
					</select>
					<div class="help-block with-errors "></div>
				</div>

				<div class="form-group">
					<label>Conversion Factor</label>
					<input type="text" class="form-control" name="conversion_factor" value="">
					<div class="help-block with-errors "></div>
				</div>

				<div class="form-group">
					<label>UOM To</label>
					<select class="form-control" name="unit_id_to">
						@foreach ($units as $key => $input)
						<option value="{{$input->id}}">{{$input->name}}</option>
						@endforeach
					</select>
					<div class="help-block with-errors "></div>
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