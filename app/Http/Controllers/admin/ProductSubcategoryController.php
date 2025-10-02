<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SubCategory;

class ProductSubcategoryController extends Controller
{
  public function index(Request $request){
    if(!empty($request->category_id)){
        $subcategories = SubCategory::where('category_id',$request->category_id)
            ->orderBy('name','asc')
            ->get();

        return response()->json(['subCategories'=>$subcategories]); // 👈 yahan change
    } else {
        return response()->json(['status'=>false,'message'=>'Category id is required']);
    }
}

}