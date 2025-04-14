<div class="modal fade" id="addProductCategory" role="dialog">
    <div class="modal-dialog">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Add Product Category</h4>
            </div>
            <Form method="post" id="form">
                <div class="modal-body">
                    <div class="alert alert-danger error-msg hidden"></div>

                    <div class="form-group">
                        <label>Name</label>
                        <input type="text" class="form-control" required name="name" value="">
                        <div class="help-block with-errors "></div>
                    </div>

                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" class="form-control" cols="30" rows="4"></textarea>
                        <div class="help-block with-errors "></div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-md btn-default" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-md btn-primary">Submit</button>
                    </div>
            </Form>
        </div>

    </div>
</div>