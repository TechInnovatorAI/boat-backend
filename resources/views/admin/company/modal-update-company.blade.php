<script type="text/javascript" src="{{ asset('js/bootstrap-multiselect.js') }}"></script>
<link rel="stylesheet" href="{{ asset('css/bootstrap-multiselect.css') }}" type="text/css" />
<div class="modal fade" id="editCompany" role="dialog">
	<div class="modal-dialog">
		<!-- Modal content-->
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal">&times;</button>
				<h4 class="modal-title">Edit Company</h4>
			</div>
			{{ Form::open(array('method' => 'post','role'=>"form",'id'=>'form')) }}
			<div class="modal-body">
				<div class="alert alert-danger error-msg hidden"></div>
				<div class="form-group">
					<label>Company Name</label>
					<input type="text" class="form-control" required name="name" value="{{$company->name}}">
					<input type="hidden" id="companyId" value="{{$company->id}}">
					<div class="help-block with-errors "></div>
				</div>

				<div class="form-group">
					<label>Website</label>
					<input type="text" class="form-control" required name="website" value="{{$company->website}}">
					<div class="help-block with-errors "></div>
				</div>

				<div class="form-group">
					<label>Address</label>
					<textarea name="address" class="form-control" cols="30" rows="3">{{$company->address}}</textarea>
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