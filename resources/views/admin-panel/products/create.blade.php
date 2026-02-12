@extends('admin-panel.layouts.app')

@section('content')

<div class="right_col" role="main">
    <div class="">
        <div class="page-title">
            <div class="title_left">
                <h3>Products</h3>
            </div>
        </div>
        <div class="clearfix"></div>
        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="x_panel">
                    <div class="x_title">
                        <h2>Products <small> Create </small></h2>
                        <div class="clearfix"></div>
                    </div>
                    <div class="x_content">
                        <br />
                        <form action="{{route('products.store')}}" enctype="multipart/form-data" method="POST" id="demo-form2" data-parsley-validate class="form-horizontal form-label-left">
                          @csrf
                            <div class="item form-group">
                                <label class="col-control-label col-md-3 col-sm-3 label-align" for="title">Title
                                    <span class="required">*</span>
                                </label>
                                <div class="col-md-6 col-sm-6">
                                    <input type="text" id="title" class="form-control" name="title" required>
                                </div>
                            </div>

                            <div class="item form-group">
                                <label class="col-control-label col-md-3 col-sm-3 label-align" for="price">Price 
                                    <span class="required">*</span>
                                </label>
                                <div class="col-md-6 col-sm-6">
                                    <input type="text" id="price" name="price" class="form-control" required>
                                </div>
                            </div>

                            <div class="item form-group">
                                <label class="col-control-label col-md-3 col-sm-3 label-align" for="discount_price">Discount Price 
                                    <span class="required">*</span>
                                </label>
                                <div class="col-md-6 col-sm-6">
                                    <input type="text" id="discount_price" name="discount_price" class="form-control" required>
                                </div>
                            </div>

                            <div class="item form-group">
                                <label class="col-control-label col-md-3 col-sm-3 label-align" for="description">Description 
                                    <span class="required">*</span>
                                </label>
                                <div class="col-md-6 col-sm-6">
                                    <textarea id="description" name="description" cols="30" rows="10" class="form-control" required></textarea>
                                </div>
                            </div>

                            <div class="item form-group">
                                <label class="col-control-label col-md-3 col-sm-3 label-align" for="category">Category 
                                    <span class="required">*</span>
                                </label>
                                <div class="col-md-6 col-sm-6">
                                    <select id="category" name="category_id" required class="form-control">
                                        <option value="">Select category</option>
                                        @foreach ($categories as $cat)
                                       <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                        @endforeach

                                    </select>
                                </div>
                            </div>

                            <div class="item form-group">
                                <label class="col-control-label col-md-3 col-sm-3 label-align" for="sub_category">Sub Category 
                                    <span class="required">*</span>
                                </label>
                                <div class="col-md-6 col-sm-6">
                                    <select id="sub_category" name="sub_category_id" required class="form-control">
    <option value="">Select sub category</option>
    @foreach ($sub_categories as $sub_cat)
        <option 
            value="{{ $sub_cat->id }}" 
            class="sub_cat_options" 
            data-category-id="{{ $sub_cat->category_id }}" 
            style="display: none;">
            {{ $sub_cat->name }}
        </option>
    @endforeach
</select>

                                </div>
                            </div>

                            <div class="item form-group">
                                <label class="col-control-label col-md-3 col-sm-3 label-align" for="image">Image 
                                    <span class="required">*</span>
                                </label>
                                <div class="col-md-6 col-sm-6">
                                    <input type="file" id="image" name="image" class="form-control">
                                </div>
                            </div>

                            <div class="ln_solid"></div>
                            <div class="item form-group">
                                <div class="col-md-6 col-sm-6 col-xs-12 offset-md-3">
                                    <button class="btn btn-primary" type="button">Cancel</button>
                                    <button class="btn btn-primary" type="reset">Reset</button>
                                    <button type="submit" class="btn btn-success">Submit</button>
                                </div>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection


@push('scripts')
<script>
$(document).ready(function() {
    $('select[name="category_id"]').change(function() {
        //console.log("I'm Here");

        var category_id = $(this).val();
        $('.sub_cat_options').hide();
        $('.sub_cat_options[data-category-id="' + category_id + '"]').show();

        // Optional: reset subcategory selection
        $('#sub_category').val('');
    });
});
</script>
@endpush
