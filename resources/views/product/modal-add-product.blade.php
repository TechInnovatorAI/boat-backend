<div>
    <!-- Modal content-->
    <button type="button" class="close" data-dismiss="modal">&times;</button>
    <h4>Add Product</h4>
</div>
<Form class="w-full max-w-xl" method="post"></Form>
<div class="modal-body">
    <div>
        <label>Product Name</label>
        <input type="text" class="form-control" required name="name" value="">
    </div>

    <div>
        <label>Product Version</label>
        <input disabled type="text" class="form-control" name="version" value="1">
        <input type="hidden" type="text" class="form-control" required name="version" value="1">
    </div>

    <div>
        <label>Product Category</label>
        <input type="hidden" name="_token" value="{{ csrf_token() }}">
        <select required name="product_category_id">
            <option value="">Select Product Category</option>
            @foreach ($product_categories as $pcId => $pcName)
                <option value="{{$pcId}}">{{$pcName}}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label>Brand</label>
        <input type="hidden" name="_token" value="{{ csrf_token() }}">
        <select required name="brand_id">
            <option value="">Select Brand</option>
            @foreach ($brands as $brandId => $brandName)
                <option value="{{$brandId}}">{{$brandName}}</option>
            @endforeach
        </select>
    </div>


    <div>
        <label>Clone product template</label>
        <select name="clone_id">
            <option value="">No clone</option>
            @foreach ($allProducts as $productId => $productData)
                <option value="{{$productData->id}}">{{$productData->name}}
                    ({{$productData->brand->name}})
                    - {{$productData->version}}</option>
            @endforeach
        </select>
    </div>

</div>
<div>
    <button type="button" class="btn" data-dismiss="modal">Close</button>
    <button type="submit" class="btn">Submit</button>
</div>

</div>

</div>
</div>
