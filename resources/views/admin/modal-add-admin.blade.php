<div class="modal fade" id="addAdmin" role="dialog">
	<div class="modal-dialog">
		<!-- Modal content-->
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal">&times;</button>
				<h4 class="modal-title">Add Admin</h4>
			</div>
			{{ Form::open(array('method' => 'post','role'=>"form",'id'=>'form')) }}
			<div class="modal-body">
				<div class="alert alert-danger error-msg hidden"></div>

				<div class="form-group">
					<label>First Name</label>
					<input type="text" class="form-control" name="firstName" value="">
					<div class="help-block with-errors "></div>
				</div>

				<div class="form-group">
					<label>Last Name</label>
					<input type="text" class="form-control" name="lastName" value="">
					<div class="help-block with-errors "></div>
				</div>

				<div class="form-group">
					<label>Email</label>
					<input type="text" class="form-control" name="email" value="">
					<div class="help-block with-errors "></div>
				</div>

				<div class="form-group">
					<label>Country</label>
					<select class="form-control" name="country">
						@foreach($countries as $countryId => $country)
						<option value="{{$country['id']}}">{{$country['name']}}</option>
						@endforeach
					</select>
					<div class="help-block with-errors "></div>
				</div>

				<div class="form-group">
					<label>Role</label>
					<select class="form-control" name="role">
						<option value="0">Global Admin</option>
						<option value="1">Admin</option>
						<option value="2">Editor</option>
						<option value="3">Viewer</option>
					</select>
					<div class="help-block with-errors "></div>
				</div>

				<div class="form-group">
					<label>Status</label>
					<select class="form-control" name="status">
						<option value="1">Active</option>
						<option value="0">Inactive</option>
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