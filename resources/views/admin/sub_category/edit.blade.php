@extends('admin.layouts.master')

@section('content')

		<div class="content-wrapper">
				<!-- Content Header (Page header) -->
				<section class="content-header">					
					<div class="container-fluid my-2">
						<div class="row mb-2">
							<div class="col-sm-6">
								<h1>Edit Sub Category</h1>
							</div>
							<div class="col-sm-6 text-right">
								<a href="{{ route('subcategories.index') }}" class="btn btn-primary">Back</a>
							</div>
						</div>
					</div>
					<!-- /.container-fluid -->
				</section>
				<!-- Main content -->
				<section class="content">
					<!-- Default box -->
					<form action="{{ route('subcategories.update', $subcategory->id) }}" method="POST" enctype="multipart/form-data">
					@csrf
                    @method('PUT')
					<div class="container-fluid">
						<div class="card">
							<div class="card-body">								
								<div class="row">
                                    <div class="col-md-12">
										<div class="mb-3">
											<label for="name">Category</label>
											<select name="category" id="category" class="form-control">
												@if($categories->isNotEmpty())
                                                    @foreach($categories as $category)
                                                        <option value="{{ $category->id }}" {{ $subcategory->category_id == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                                    @endforeach
                                                @endif
                                            </select>
										</div>
									</div>
									<div class="col-md-6">
										<div class="mb-3">
											<label for="name">Name</label>
											<input type="text" value="{{ $subcategory->name }}" name="name" id="name" class="form-control @error('name') is-invalid @enderror" placeholder="Name">	
										</div>
										 @error('name')
										<p class="text-danger">{{ $message }}</p>
									@enderror
										<p></p>
									</div>
									<div class="col-md-6">
										<div class="mb-3">
											<label for="email">Slug</label>
											<input type="text" value="{{ $subcategory->slug }}" name="slug" id="slug" class="form-control @error('slug') is-invalid @enderror" placeholder="Slug">	
										</div>
										 @error('slug')
										<p class="text-danger">{{ $message }}</p>
									@enderror
									</div>									
								</div>

                                  <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="status">Status</label>
                                    <select name="status" id="status" class="form-control">
                                        <option value="1" {{ old('status', $subcategory->status) == 1 ? 'selected' : '' }}>Active</option>
                                        <option value="0" {{ old('status', $subcategory->status) == 0 ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                    @error('status')
                                        <p class="text-danger">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

							  <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="showHome">Show on Home</label>
                                    <select name="showHome" id="showHome" class="form-control">
                                        <option value="yes" {{ $subcategory->showHome == 'yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="no" {{ $subcategory->showHome == 'no' ? 'selected' : '' }}>No</option>
                                    </select>
                                    @error('showHome')
                                        <p class="text-danger">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
							</div>							
						</div>
						<div class="pb-5 pt-3">
							<button  type="submit" class="btn btn-primary">update</button>
							<a href="{{ route('subcategories.index') }}" class="btn btn-outline-dark ml-3">Cancel</a>
						</div>
					</div>
					</form>
					<!-- /.card -->
				</section>
				<!-- /.content -->
			</div>		
			

@endsection

