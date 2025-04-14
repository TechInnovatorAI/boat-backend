<div class="modal fade" id="editVersion" role="dialog">
	<div class="modal-dialog">
		<!-- Modal content-->
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal">&times;</button>
				<h4 class="modal-title">Edit App Version</h4>
			</div>
			{{ Form::open(array('method' => 'post','role'=>"form",'id'=>'form')) }}
			<input type="hidden" id="versionId" value="{{ $version->id }}">
			<div class="modal-body">
				<div class="alert alert-danger error-msg hidden"></div>
				<div class="form-group">
					<label>Version</label>
					<input type="text" class="form-control" name="version" value="{{ $version->version }}">
					<div class="help-block with-errors "></div>
				</div>

				<div class="form-group">
					<label>Type</label>
					<select class="form-control" name="type">
						<option value="iOS" {{$version->type === 'iOS' ? 'selected': ''}}>iOS</option>
						<option value="Android" {{$version->type === 'Android' ? 'selected': ''}}>Android</option>
					</select>

					<div class="help-block with-errors "></div>
				</div>

				<div class="form-group">
					<label>Default</label>
					<select class="form-control" name="defaultVersion">
						<option value="1">True</option>
						<option value="0">False</option>
					</select>
					<div class="help-block with-errors "></div>
				</div>

				<div class="form-group">
					<label>Release notes</label>
					<textarea type="text" class="form-control" name="releaseNotes" rows="5" style="resize: none;">{{ $version->release_notes }}</textarea>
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