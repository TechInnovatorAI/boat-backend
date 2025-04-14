<div class="modal fade" id="uploadModel" role="dialog">
	<div class="modal-dialog">
		<!-- Modal content-->
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal">&times;</button>
				<h4 class="modal-title">Upload Documents</h4>
			</div>
			{{ Form::open(array('method' =>
      'post','role'=>"form",'id'=>'documentUploadForm','enctype'=>'multipart/form-data','name'=>'documentUploadForm'))
      }}
			<div class="modal-body">
				<div class="alert alert-danger error-msg hidden"></div>
				<div class="form-group">
					<input type="hidden" name="_token" value="{{ csrf_token() }}">
					<input type="hidden" name="product_id" value="{{ $product['id'] }}">
					<input class="form-control" id="uploadDocument" type="file" multiple name="documents[]" id="documentUpload">
					<div class="help-block with-errors "></div>
				</div>
				<div class="progress hidden">
					<div class="bar"></div>
					<div class="percent">0%</div>
				</div>
				<br><br>
				<div id="status"></div>
				<div class="modal-footer">
					<button type="button" class="btn btn-md btn-default" data-dismiss="modal">Close</button>
					<button type="submit" class="btn btn-md btn-primary">Upload</button>
				</div>
				{{ Form::close() }}
			</div>
		</div>
	</div>
</div>