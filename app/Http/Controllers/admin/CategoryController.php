<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;


class CategoryController extends Controller
{
    public function index(Request $request){
        //
      $categories = Category::with('sub_category')->orderBy('id', 'asc');
       
      if(!empty($request->search)){
        $categories->where('name','like','%'.$request->search.'%');
      }

        $categories = $categories->paginate(10);
        return view('admin.category.list', compact('categories'));

    }

      public function create(){
        return view('admin.category.create');
        
    }

    

     public function store(Request $request){

        //validation
        $request->validate([
            'name'=>'required|unique:categories,name',
            'slug'=>'required|unique:categories,slug',
            'image' => 'nullable',
            'status'=>'nullable|in:0,1',
        ]);


         // Image save
    $fileName = null;
    if ($request->hasFile('image')) {
        $fileName = time() . '_' . $request->image->getClientOriginalName();
        $request->image->move(public_path('uploads/categories'), $fileName);
    }
       // Data insert
    Category::create([
        'name' => $request->name,
        'slug' => $request->slug,
        'image' => $fileName,
        'status' => $request->status,
        'showHome' => $request->showHome,
    ]); 

    // Redirect with success message
    return redirect()->route('category.index')->with('success', 'Category created successfully!');
}

     public function edit($categoryId, Request $request){
        $category = Category::find($categoryId);

        if(empty($category)){
            return redirect()->route('category.index')->with('error', 'Category not found!');
        }
        return view('admin.category.edit', compact('category'));
    }

     public function update(Request $request, $id){
    $category = Category::find($id);

    if(empty($category)){
        return redirect()->route('category.index')->with('error', 'Category not found!');
    }

    // Validation
    $request->validate([
        'name'  => 'required|unique:categories,name,'.$category->id,
        'slug'  => 'required|unique:categories,slug,'.$category->id,
        'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        'status'=> 'nullable|in:0,1',
    ]);

    // Update fields
    $category->name   = $request->name;
    $category->slug   = $request->slug;
    $category->status = $request->status ?? 0;
    $category->showHome = $request->showHome;

    // Image update
    if($request->hasFile('image')){
        // Old image delete if exists
        $oldPath = public_path('uploads/categories/'.$category->image);
        if(file_exists($oldPath) && $category->image){
            unlink($oldPath);
        }

        $file     = $request->file('image');
        $fileName = time().'.'.$file->getClientOriginalExtension();
        $file->move(public_path('uploads/categories'), $fileName);

        $category->image = $fileName;
    }

    $category->save();

    return redirect()->route('category.index')->with('success','Category updated successfully!');
}

public function destroy($id)
{
    $category = Category::find($id);

    if(empty($category)){
        return redirect()->route('category.index')->with('error', 'Category not found!');
    }

    // Delete image if exists
    $oldPath = public_path('uploads/categories/'.$category->image);
    if(file_exists($oldPath) && $category->image){
        unlink($oldPath);
    }

    $category->delete();

    return redirect()->route('category.index')->with('success', 'Category deleted successfully!');
}


}