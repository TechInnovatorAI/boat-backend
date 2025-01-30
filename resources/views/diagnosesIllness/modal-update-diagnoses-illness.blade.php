<script type="text/javascript" src="{{ asset('js/bootstrap-multiselect.js') }}"></script>
<link rel="stylesheet" href="{{ asset('css/bootstrap-multiselect.css') }}" type="text/css" />
<div class="modal fade" id="editDiagnosesIllness" role="dialog">
	<div class="modal-dialog">
		<!-- Modal content-->
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal">&times;</button>
				<h4 class="modal-title">Edit Diagnoses Illness</h4>
			</div>
			{{ Form::open(array('method' => 'post','role'=>"form",'id'=>'form')) }}
			<div class="modal-body">
				<div class="alert alert-danger error-msg hidden"></div>
				<div class="form-group">
					<label>ICD 11 Code</label>
					<input type="text" class="form-control" required value="{{$diagnosesIllness->icd_code}}" name="icdCode">
					<div class="help-block with-errors "></div>
				</div>

				<div class="form-group">
					<label>ICD 10 Code</label>
					<input type="text" class="form-control" required value="{{$diagnosesIllness->icd10_code}}" name="icd10Code">
					<div class="help-block with-errors "></div>
				</div>

				<div class="form-group">
					<input type="hidden" id="diagnosesIllnessId" value="{{$diagnosesIllness->id}}">

					<label>Type</label>
					<select class="form-control" name="type">
						<option value="condition" {{$diagnosesIllness->type === 'condition' ? 'selected': ''}}>Condition</option>
						<option value="symptom" {{$diagnosesIllness->type === 'symptom' ? 'selected': ''}}>Symptom</option>
					</select>
					<div class="help-block with-errors "></div>
				</div>

				<div class="form-group">
					<label>Approval status</label>
					<select class="form-control" name="status">
						<option value="0" {{$diagnosesIllness->status === 0 ? 'selected': ''}}>In review</option>
						<option value="1" {{$diagnosesIllness->status === 1 ? 'selected': ''}}>Approved</option>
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