<div class="modal fade" id="editAdmin" role="dialog">
	<div class="modal-dialog">
		<!-- Modal content-->
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal">&times;</button>
				<h4 class="modal-title">Edit Admin</h4>
			</div>
			{{ Form::open(array('method' => 'post','role'=>"form",'id'=>'form')) }}
			<input type="hidden" id="adminId" value="{{ $admin->id }}">
			<div class="modal-body">
				<div class="alert alert-danger error-msg hidden"></div>

				<div class="form-group">
					<label>First Name</label>
					<input type="text" class="form-control" name="firstName" value="{{ $admin->first_name }}">
					<div class="help-block with-errors "></div>
				</div>

				<div class="form-group">
					<label>Last Name</label>
					<input type="text" class="form-control" name="lastName" value="{{ $admin->last_name }}">
					<div class="help-block with-errors "></div>
				</div>

				<div class="form-group">
					<label>Email</label>
					<input type="text" class="form-control" name="email" value="{{ $admin->email }}">
					<div class="help-block with-errors "></div>
				</div>

				<div class="form-group">
					<label>Password</label>
					<input type="password" id="togglePasswordInput" class="form-control" name="password" value="{{ $admin->password }}">
					<input type="checkbox" id="toggleShowPassword" style="margin-right: 4px;">Show Password
					<div class="help-block with-errors "></div>
				</div>

				<div class="form-group">
					<label>Country</label>
					<select class="form-control" name="country">
						@foreach($countries as $countryId => $country)
						<option value="{{$country['id']}}" {{ $country['id'] === $admin['country'] ? 'selected' : '' }}>{{$country['name']}}
						</option>
						@endforeach
					</select>
					<div class="help-block with-errors "></div>
				</div>

				<div class="form-group">
					<label>Role</label>
					<select class="form-control" name="role">
						<option value="0" {{ $admin->role === 0 ? 'selected' : '' }}>Global Admin</option>
						<option value="1" {{ $admin->role === 1 ? 'selected' : '' }}>Admin</option>
						<option value="2" {{ $admin->role === 2 ? 'selected' : '' }}>Editor</option>
						<option value="3" {{ $admin->role === 3 ? 'selected' : '' }}>Viewer</option>
					</select>
					<div class="help-block with-errors "></div>
				</div>

				<div class="form-group">
					<label>Status</label>
					<select class="form-control" name="status">
						<option value="1" {{ $admin->status === 1 ? 'selected' : '' }}>Active</option>
						<option value="0" {{ $admin->status === 0 ? 'selected' : '' }}>Inactive</option>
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