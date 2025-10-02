@extends('admin.layouts.master')
@section('title','Create Product')
@section('content')




<!-- Content Wrapper. Contains page content -->
			<div class="content-wrapper">
				<!-- Content Header (Page header) -->
				<section class="content-header">					
					<div class="container-fluid my-2">
						<div class="row mb-2">
							<div class="col-sm-6">
								<h1>Edit Product</h1>
							</div>
							<div class="col-sm-6 text-right">
								<a href="products.html" class="btn btn-primary">Back</a>
							</div>
						</div>
					</div>
					<!-- /.container-fluid -->
				</section>
				<!-- Main content -->
				<section class="content">
					<!-- Default box -->
                     <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf   
                        @method('PUT')
					<div class="container-fluid">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="card mb-3">
                                    <div class="card-body">								
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="mb-3">
                                                    <label for="title">Title</label>
                                                    <input type="text" value="{{ old('title', $product->title) }}" name="title" id="title" class="form-control  @error('title') is-invalid @enderror" placeholder="Title">	
                                                </div>
                                                @error('title')
                                                    <div class="alert alert-danger">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="col-md-12">
                                                <div class="mb-3">
                                                    <label for="title">Slug</label>
                                                    <input type="text" value="{{ old('slug', $product->slug) }}" name="slug" id="slug" class="form-control @error('slug') is-invalid @enderror" placeholder="Slug">	
                                                </div>
                                                @error('slug')
                                                    <div class="alert alert-danger">{{ $message }}</div>    
                                                @enderror
                                            </div>
                                            <div class="col-md-12">
                                                <div class="mb-3">
                                                    <label for="description">Description</label>
                                                    <textarea   name="description" id="description" cols="30" rows="10" class="summernote" placeholder="Description">{{ old('description', $product->description) }}</textarea>
                                                </div>
                                            </div>                                            
                                        </div>
                                    </div>	                                                                      
                                  </div>
                                    <div class="card mb-3">
                                    <div class="card-body">
                                        <h2 class="h4 mb-3">Media</h2>

                                        {{-- Existing Images --}}
                                        <div class="row mb-3">
                                            @foreach($product->tempImages as $img)
                                                <div class="col-md-3 mb-2">
                                                    <img src="{{ asset($img->image_path) }}" class="img-thumbnail" width="100" height="100">
                                                </div>
                                            @endforeach
                                        </div>

                                        {{-- File input for new images --}}
                                        <div class="mb-3">
                                            <label for="image">Add New Images</label>
                                            <input type="file" name="image[]" multiple class="form-control">
                                        </div>
                                    </div>
                                </div>

                                <div class="card mb-3">
                                    <div class="card-body">
                                        <h2 class="h4 mb-3">Pricing</h2>								
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="mb-3">
                                                    <label for="price">Price</label>
                                                    <input type="text"  value="{{ old('price', $product->price) }}" name="price" id="price" class="form-control @error('price') is-invalid @enderror" placeholder="Price">	
                                                </div>
                                                @error('price')
                                                    <div class="alert alert-danger">{{ $message }}</div>
                                                @enderror

                                            </div>
                                            <div class="col-md-12">
                                                <div class="mb-3">
                                                    <label for="compare_price">Compare at Price</label>
                                                    <input type="text" value="{{ old('compare_price', $product->compare_price) }}" name="compare_price" id="compare_price" class="form-control" placeholder="Compare Price">
                                                    <p class="text-muted mt-3">
                                                        To show a reduced price, move the product’s original price into Compare at price. Enter a lower value into Price.
                                                    </p>	
                                                </div>
                                            </div>                                            
                                        </div>
                                    </div>	                                                                      
                                </div>
                                <div class="card mb-3">
                                    <div class="card-body">
                                        <h2 class="h4 mb-3">Inventory</h2>								
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="sku">SKU (Stock Keeping Unit)</label>
                                                    <input type="text"  value="{{ old('sku', $product->sku) }}" name="sku" id="sku" class="form-control @error('sku') is-invalid @enderror" placeholder="sku">	
                                                </div>
                                                @error('sku')
                                                    <div class="alert alert-danger">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="barcode">Barcode</label>
                                                    <input type="text" value="{{ old('barcode', $product->barcode) }}" name="barcode" id="barcode" class="form-control" placeholder="Barcode">	
                                                </div>
                                            </div>   
                                            <div class="col-md-12">
                                                <div class="mb-3">
                                                    <div class="custom-control custom-checkbox">
                                                        <input class="custom-control-input" type="checkbox" id="track_qty" name="track_qty" {{ $product->track_qty == 'yes' ? 'checked' : '' }}>
                                                        <label for="track_qty" class="custom-control-label">Track Quantity</label>
                                                    </div>
                                                </div>
                                                <div class="mb-3">
                                                    <input type="number" min="0" name="qty" id="qty" class="form-control" placeholder="Qty" value="{{ old('qty', $product->qty) }}">	
                                                </div>
                                            </div>                                         
                                        </div>
                                    </div>	                                                                      
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card mb-3">
                                    <div class="card-body">	
                                        <h2 class="h4 mb-3">Product status</h2>
                                        <div class="mb-3">
                                           <select name="status" id="status" class="form-control @error('status') is-invalid @enderror">
                                            <option value="1" {{ old('status', $product->status) == 1 ? 'selected' : '' }}>Active</option>
                                            <option value="0" {{ old('status', $product->status) == 0 ? 'selected' : '' }}>Block</option>
                                        </select>
                                        </div>
                                        @error('status')
                                            <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div> 
                                <div class="card">
                                    <div class="card-body" >	
                                        <h2 class="h4  mb-3">Product category</h2>
                                        <div class="mb-3">
                                            <label for="category">Category</label>
                                            <select name="category"  id="category" class="form-control @error('category') is-invalid @enderror">
                                                <option value="">Select Category</option>
                                                @if($categories->isNotEmpty())
                                               @foreach($categories as $category)
                                                   <option value="{{$category->id}}" {{ old('category', $product->category_id) == $category->id ? 'selected' : '' }}>{{$category->name}}</option>
                                               @endforeach
                                               @endif
                                            </select>
                                            @error('category')

                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                     <div class="form-group">
                                    <label for="sub_category">Sub Category</label>
                                    <select name="sub_category" id="sub_category" class="form-control">
                                        <option value="">--Select Sub Category--</option>
                                        @foreach($sub_categories as $sub)
                                            <option value="{{ $sub->id }}" {{ old('sub_category', $product->sub_category_id) == $sub->id ? 'selected' : '' }}>{{ $sub->name }}</option>
                                        @endforeach
                                    </select>
                                </div>


                                     
                                    </div>
                                </div> 
                                <div class="card mb-3">
                                    <div class="card-body">	
                                        <h2 class="h4 mb-3">Product brand</h2>
                                        <div class="mb-3">
                                            <select name="brand" id="brand" class="form-control">
                                                <option value="">Select Brand</option>
                                                @if($brands->isNotEmpty())
                                                    @foreach($brands as $brand)
                                                        <option value="{{$brand->id}}" {{ old('brand', $product->brand_id) == $brand->id ? 'selected' : '' }}>{{$brand->name}}</option>
                                                    @endforeach
                                                @endif
                                            </select>
                                        </div>
                                    </div>
                                </div> 
                                <div class="card mb-3">
                                    <div class="card-body">	
                                        <h2 class="h4 mb-3">Featured product</h2>
                                        <div class="mb-3">
                                           <select name="is_featured" id="is_featured" class="form-control @error('is_featured') is-invalid @enderror">
                                            <option value="no" {{ old('is_featured', $product->is_featured) == 'no' ? 'selected' : '' }}>No</option>
                                            <option value="yes" {{ old('is_featured', $product->is_featured) == 'yes' ? 'selected' : '' }}>Yes</option>
                                        </select>
                                        </div>
                                        @error('is_featured')
                                            <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>                                 
                            </div>
                        </div>
						
						<div class="pb-5 pt-3">
							<button  type="submit" class="btn btn-primary">Update</button>
							<a href="products.html" class="btn btn-outline-dark ml-3">Cancel</a>
						</div>
					</div>
                    </form>
					<!-- /.card -->
				</section>
				<!-- /.content -->
			</div>



<!-- jQuery load karna zaruri hai -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function(){
    $('#category').change(function(){
        var category_id = $(this).val();
        if(category_id){
            $.ajax({
                url: "{{ url('admin/product-productsubcategory') }}?category_id=" + category_id,
                type: "GET",
                dataType: "json",
             



                success: function(response){
    $('#sub_category').find('option').not(':first').remove();

    $.each(response.data, function(key,value){   // 👈 yahan change
        $('#sub_category').append('<option value="'+value.id+'">'+value.name+'</option>');
    });
}

                error:function(){
                    alert("Error");
                }
            });
        }
    });
});
</script>




@endsection