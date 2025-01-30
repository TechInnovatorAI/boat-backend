<!-- Include the plugin's CSS and JS: -->
<script type="text/javascript" src="{{ asset('js/bootstrap-multiselect.js') }}"></script>
<link rel="stylesheet" href="{{ asset('css/bootstrap-multiselect.css') }}" type="text/css" />

<div class="modal fade" id="addCompany" role="dialog">
	<div class="modal-dialog">
		<!-- Modal content-->
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal">&times;</button>
				<h4 class="modal-title">Add Company</h4>
			</div>
			{{ Form::open(array('method' => 'post','role'=>"form",'id'=>'form')) }}
			<div class="modal-body">
				<div class="alert alert-danger error-msg hidden"></div>
				<div class="form-group">
					<label>Company Name</label>
					<input type="text" class="form-control" required name="name" value="">
					<div class="help-block with-errors "></div>
				</div>

				<div class="form-group">
					<label>Website</label>
					<input type="text" class="form-control" required name="website" value="">
					<div class="help-block with-errors "></div>
				</div>

				<div class="form-group">
					<label>Address</label>
					<textarea name="address" class="form-control" cols="30" rows="3"></textarea>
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