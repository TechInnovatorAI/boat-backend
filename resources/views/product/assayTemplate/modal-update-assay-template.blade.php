<div class="modal fade" id="editMeasure" role="dialog">
	<div class="modal-dialog">
		<!-- Modal content-->
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal">&times;</button>
				<h4 class="modal-title">Edit Measure</h4>
			</div>
			{{ Form::open(array('method' => 'post','role'=>"form",'id'=>'form')) }}
			<div class="modal-body">
				<div class="alert alert-danger error-msg hidden">
				</div>
				<div class="form-group">
					<label>Master Assay</label>
					<input type="hidden" name="_token" value="{{ csrf_token() }}">
					<input type="hidden" id="assayTemplateId" name="id" value="{{ $assayTemplate['id'] }}">
					<select class="form-control" required name="master_assay_id">
						<option value="">Select Master Assay</option>
						@foreach ($master_assays as $maID => $maName)
						<option {{ $maID==$assayTemplate['master_assay_id'] ? 'selected' : '' }} value="{{$maID}}">{{$maName}}
						</option>
						@endforeach
					</select>
					<div class="help-block with-errors "></div>
				</div>
				<div class="form-group">
					<label>Assay Label</label>
					<input type="text" class="form-control" required name="assay_label" value="{{ $assayTemplate->assay_label }}">
					<div class="help-block with-errors "></div>
				</div>
				<div class="form-group">
					<label>Time (Seconds)</label>
					<input type="number" class="form-control" name="assay_time" value="{{ $assayTemplate->assay_time }}">
					<div class="help-block with-errors "></div>
				</div>
				<div class="form-group">
					<label>Unit conversion base</label>
					<select class="form-control" required name="unit_conversion_base">
						<option value="">Select Unit of measure</option>
						@foreach ($unitsEdit as $unit)
						<option {{ $unit->id==$assayTemplate['unit_conversion_base'] ? 'selected' : '' }} value="{{$unit->id}}">{{$unit->name}}
						</option>
						@endforeach
					</select>
					<div class="help-block with-errors "></div>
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