<div class="modal fade" id="editUnit" role="dialog">
	<div class="modal-dialog">
		<!-- Modal content-->
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal">&times;</button>
				<h4 class="modal-title">Edit Unit of Measure</h4>
			</div>
			{{ Form::open(array('method' => 'post','role'=>"form",'id'=>'form')) }}
			<input type="hidden" id="unitId" value="{{ $unit->id }}">
			<div class="modal-body">
				<div class="alert alert-danger error-msg hidden"></div>
				<div class="form-group">
					<label>UOM Name</label>
					<input type="text" class="form-control" name="name" value="{{ $unit->name }}">
					<div class="help-block with-errors "></div>
				</div>

				<div class="form-group">
					<label>System</label>
					<select class="form-control" name="system">
						<option value="SI" {{ $unit->system === 'SI' ? 'selected' : '' }}>SI</option>
						<option value="Conventional" {{ $unit->system === 'Conventional' ? 'selected' : '' }}>Conventional</option>
					</select>
					<div class="help-block with-errors "></div>
				</div>

				<div class="form-group">
					<label>Description</label>
					<textarea name="description" class="form-control" cols="30" rows="4">{{ $unit->description }}</textarea>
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