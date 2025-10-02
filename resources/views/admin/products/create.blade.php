@extends('admin.layouts.master')
@section('title','Create Product')
@section('content')

<div class="content-wrapper">
    <section class="content-header">					
        <div class="container-fluid my-2">
            <div class="row mb-2">
                <div class="col-sm-6"><h1>Create Product</h1></div>
                <div class="col-sm-6 text-right">
                    <a href="{{ route('products.index') }}" class="btn btn-primary">Back</a>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf   
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-8">

                        <!-- Product Info -->
                        <div class="card mb-3">
                            <div class="card-body">
                                <div class="mb-3">
                                    <label for="title">Title</label>
                                    <input type="text" name="title" class="form-control" placeholder="Title" value="{{ old('title') }}">
                                    @error('title') <div class="text-danger">{{ $message }}</div> @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="slug">Slug</label>
                                    <input type="text" name="slug" class="form-control" placeholder="Slug" value="{{ old('slug') }}">
                                    @error('slug') <div class="text-danger">{{ $message }}</div> @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="description">Description</label>
                                    <textarea name="description" class="form-control" rows="5">{{ old('description') }}</textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Media Upload -->
                        <div class="card mb-3">
                            <div class="card-body">
                                <h4>Media</h4>
                                <input type="file" name="image[]" multiple class="form-control" id="image">
                                <small class="text-muted">You can upload multiple images (jpeg, png, jpg, gif, svg)</small>
                                @error('image') <div class="text-danger">{{ $message }}</div> @enderror
                                @error('image.*') <div class="text-danger">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <!-- Pricing -->
                        <div class="card mb-3">
                            <div class="card-body">
                                <h4>Pricing</h4>
                                <div class="mb-3">
                                    <label>Price</label>
                                    <input type="text" name="price" class="form-control" value="{{ old('price') }}">
                                    @error('price') <div class="text-danger">{{ $message }}</div> @enderror
                                </div>
                                <div class="mb-3">
                                    <label>Compare at Price</label>
                                    <input type="text" name="compare_price" class="form-control" value="{{ old('compare_price') }}">
                                </div>
                            </div>
                        </div>

                        <!-- Inventory -->
                        <div class="card mb-3">
                            <div class="card-body">
                                <h4>Inventory</h4>
                                <div class="mb-3">
                                    <label>SKU</label>
                                    <input type="text" name="sku" class="form-control" value="{{ old('sku') }}">
                                    @error('sku') <div class="text-danger">{{ $message }}</div> @enderror
                                </div>
                                <div class="mb-3">
                                    <label>Quantity</label>
                                    <input type="number" name="qty" class="form-control" value="{{ old('qty',0) }}">
                                </div>
                                <div class="mb-3 form-check">
                                    <input type="checkbox" name="track_qty" class="form-check-input" checked>
                                    <label class="form-check-label">Track Quantity</label>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="col-md-4">

                        <!-- Status -->
                        <div class="card mb-3">
                            <div class="card-body">
                                <h4>Status</h4>
                                <select name="status" class="form-control">
                                    <option value="1" {{ old('status') == 1 ? 'selected' : '' }}>Active</option>
                                    <option value="0" {{ old('status') == 0 ? 'selected' : '' }}>Block</option>
                                </select>
                            </div>
                        </div>

                        <!-- Category -->
                        <div class="card mb-3">
                            <div class="card-body">
                                <h4>Category</h4>
                                <select name="category" id="category" class="form-control">
                                    <option value="">--Select Category--</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ old('category') == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('category') <div class="text-danger">{{ $message }}</div> @enderror

                                <div class="mt-2">
                                    <label>Sub Category</label>
                                    <select name="sub_category" id="sub_category" class="form-control">
                                        <option value="">--Select Sub Category--</option>
                                        @foreach($sub_categories as $sub)
                                            <option value="{{ $sub->id }}" {{ old('sub_category') == $sub->id ? 'selected' : '' }}>
                                                {{ $sub->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Brand -->
                        <div class="card mb-3">
                            <div class="card-body">
                                <h4>Brand</h4>
                                <select name="brand" class="form-control">
                                    <option value="">--Select Brand--</option>
                                    @foreach($brands as $brand)
                                        <option value="{{ $brand->id }}" {{ old('brand') == $brand->id ? 'selected' : '' }}>
                                            {{ $brand->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Featured -->
                        <div class="card mb-3">
                            <div class="card-body">
                                <h4>Featured Product</h4>
                                <select name="is_featured" class="form-control">
                                    <option value="no" {{ old('is_featured') == 'no' ? 'selected' : '' }}>No</option>
                                    <option value="yes" {{ old('is_featured') == 'yes' ? 'selected' : '' }}>Yes</option>
                                </select>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="pt-3 pb-5">
                    <button type="submit" class="btn btn-primary">Create</button>
                    <a href="{{ route('products.index') }}" class="btn btn-outline-dark">Cancel</a>
                </div>

            </div>
        </form>
    </section>
</div>

@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    // Dynamic Subcategory
    $(document).ready(function(){
        $('#category').change(function(){
            var category_id = $(this).val();
            if(category_id){
                $.ajax({
                    url: "{{ url('admin/product-productsubcategory') }}?category_id=" + category_id,
                    type: "GET",
                    dataType: "json",
                    success: function(response){
                        $('#sub_category').html('<option value="">--Select Sub Category--</option>');
                        $.each(response.data, function(key,value){
                            $('#sub_category').append('<option value="'+value.id+'">'+value.name+'</option>');
                        });
                    }
                });
            }
        });
    });
</script>
@endsection
