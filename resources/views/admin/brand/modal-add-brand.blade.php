<div class="modal fade" id="addBrand" role="dialog">
    <div class="modal-dialog">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Add Brand</h4>
            </div>
            <Form method="post" id="form">
                <div class="modal-body">
                    <div class="alert alert-danger error-msg hidden"></div>
                    <div class="form-group">
                        <label>Company</label>
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        <select class="form-control" required name="company_id">
                            <option value="">Select Company</option>
                            @foreach($companies as $companyId => $company)
                                <option value="{{$companyId}}">{{$company}}</option>
                            @endforeach
                        </select>
                        <div class="help-block with-errors "></div>
                    </div>
                    <div class="form-group">
                        <label>Brand Name</label>
                        <input type="text" class="form-control" required name="name" value="">
                        <div class="help-block with-errors "></div>
                    </div>
                    <div class="form-group">
                        <label>Brand Description</label>
                        <textarea name="description" class="form-control" rows="4"></textarea>
                        <div class="help-block with-errors "></div>
                    </div>
                    <div class="form-group">
                        <label>Website Link</label>
                        <input type="text" class="form-control" required name="url" value="">
                        <div class="help-block with-errors "></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-md btn-default" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-md btn-primary">Submit</button>
                </div>
            </Form>
        </div>
    </div>
</div>