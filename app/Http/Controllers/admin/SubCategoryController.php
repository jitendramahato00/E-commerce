<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Subcategory;

class SubCategoryController extends Controller
{
 public function index(Request $request){
        //
        $subcategories= SubCategory::select('sub_categories.*', 'categories.name as categoryName')
        ->leftJoin('categories', 'categories.id', '=', 'sub_categories.category_id')
        ->orderBy('sub_categories.id', 'asc');
      if(!empty($request->search)){
        $subcategories->where('sub_categories.name','like','%'.$request->search.'%');
      }

        $subcategories = $subcategories->paginate(10);
        return view('admin.sub_category.list', compact('subcategories'));

    }


    public function create(){
        $categories = Category::orderBy('name','asc')->get();
        $data['categories'] = $categories;
        return view('admin.sub_category.create', $data);
    }
    public function store(Request $request){

        //validation
        $request->validate([
            'category'=>'required|exists:categories,id',
            'name'=>'required|unique:sub_categories,name',
            'slug'=>'required|unique:sub_categories,slug',
           
        ]);
        $showHomeValue = $request->has('showHome') ? 'yes' : 'no';
       // Data insert
         Subcategory::create([
          'category_id' => $request->category,
          'name' => $request->name,
          'slug' => $request->slug,
          'status' => $request->status,
          'showHome' => $showHomeValue,
         
         ]);

    // Redirect with success message
    return redirect()->route('subcategories.index')->with('success', 'SubCategory created successfully!');
}

public function edit($id, Request $request)
{
    $subcategory = Subcategory::find($id);

    if (empty($subcategory)) {
        return redirect()->route('subcategories.index')->with('error', 'SubCategory not found');
    }

    // Categories fetch karo
    $categories = Category::orderBy('name', 'asc')->get();

    // Subcategory aur categories dono pass karo
    return view('admin.sub_category.edit', compact('subcategory', 'categories'));
}
public function update($id, Request $request)
{
    $subcategory = Subcategory::find($id);

    if (empty($subcategory)) {
        return redirect()->route('subcategories.index')->with('error', 'SubCategory not found!');
    }

    // Validation (status ko remove kar diya)
    $request->validate([
        'category' => 'required|exists:categories,id',
        'name' => 'required|unique:sub_categories,name,' . $subcategory->id,
        'slug' => 'required|unique:sub_categories,slug,' . $subcategory->id,
    ]);

    // Data update
    $subcategory->name = $request->name;
    $subcategory->slug = $request->slug;
    $subcategory->status = $request->status ?? 0;
    $subcategory->category_id = $request->category;
   
    $subcategory->showHome = $request->has('showHome') ? 'yes' : 'no';

    $subcategory->save();

    return redirect()->route('subcategories.index')->with('success', 'SubCategory updated successfully!');
}
public function destroy($id)
{
    $subcategory = Subcategory::find($id);

    if (empty($subcategory)) {
        return redirect()->route('subcategories.index')->with('error', 'SubCategory not found!');
    }

    $subcategory->delete();

    return redirect()->route('subcategories.index')->with('success', 'SubCategory deleted successfully!');

}
}


