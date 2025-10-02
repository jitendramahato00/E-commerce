<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subcategory;
use App\Models\Category;
use App\Models\brand;
use App\Models\Product;

class ShopController extends Controller
{
    public function index(Request $request, $categorySlug=null, $subcategorySlug=null){

        $categorySelected = "";
        $subcategorySelected = "";
        $categories = Category::orderBy('name','asc')->with('sub_category')->where('status', 1)->get();
        $brands = brand::orderBy('name','asc')->where('status', 1)->get();
        $products = Product::where('status', 1);

        if(!empty($categorySlug)){
            $category = Category::where('slug', $categorySlug)->first();
            $products = $products->where('category_id', $category->id);
            $categorySelected = $category->id;
        }

        if($subcategorySlug){
            $subcategory = SubCategory::where('slug', $subcategorySlug)->first();
            
          $products = $products->where('sub_category_id', $subcategory->id);
            $subcategorySelected = $subcategory->id;
            }
        
        $products = $products->orderBy('id', 'desc');
        $products = $products->get();

        $data['categories'] = $categories;
        $data['brands'] = $brands;
        $data['products'] = $products;
        $data['categorySelected'] = $categorySelected;
        $data['subcategorySelected'] = $subcategorySelected;
        return view('frontend.shop', $data);
    }
}
