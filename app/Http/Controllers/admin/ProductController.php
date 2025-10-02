<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\brand;
use App\Models\SubCategory;
use App\Models\TempImage;


class ProductController extends Controller
{
  public function index(Request $request)
{
    $query = Product::with('category','subCategory','brand')->orderBy('id','asc');

    if(!empty($request->search)){
        $query->where('title','like','%'.$request->search.'%'); // name nahi title hoga
    }

    $products = $query->paginate(10);

    return view('admin.products.list',compact('products'));
}




    public function create(){
        $data=[];
        $categories = Category::orderBy('name','asc')->get();
        $data['categories']=$categories;
        $brands = brand::orderBy('name','asc')->get();
        $data['brands']=$brands;
        $sub_categories = SubCategory::orderBy('name','asc')->get();
        $data['sub_categories']=$sub_categories;
        return view('admin.products.create',$data);

    }
 public function store(Request $request)
{
    $request->validate([
        'title'         => 'required|string|max:255',
        'slug'          => 'required|string|max:255|unique:products,slug',
        'price'         => 'required|numeric',
        'compare_price' => 'nullable|numeric',
        'description'   => 'nullable|string',
        'sku'           => 'required|string|max:255',
        'barcode'       => 'nullable|string|max:255',
        'qty'           => 'nullable|integer',
        'status'        => 'required|in:0,1',
        'category'      => 'required|exists:categories,id',
        'sub_category'  => 'nullable|exists:sub_categories,id',
        'brand'         => 'nullable|exists:brands,id',
        'is_featured'   => 'required|in:yes,no',
        'track_qty'     => 'nullable|in:yes,no',
        'image'         => 'nullable',
        'image.*'       => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
    ]);

    $product = new Product();
    $product->title           = $request->title;
    $product->slug            = $request->slug;
    $product->description     = $request->description;
    $product->price           = $request->price;
    $product->compare_price   = $request->compare_price;
    $product->sku             = $request->sku;
    $product->barcode         = $request->barcode;
    $product->qty             = $request->qty ?? 0;
    $product->status          = $request->status;
    $product->category_id     = $request->category;
    $product->sub_category_id = $request->sub_category ?? null;
    $product->brand_id        = $request->brand;
    $product->is_featured     = $request->is_featured;
    $product->track_qty       = $request->track_qty ? 'yes' : 'no';

    $product->save();

    // Multiple images
    if($request->hasFile('image')){
        foreach($request->file('image') as $img){
            $image_name = time().'_'.$img->getClientOriginalName();
            $img->move(public_path('images'), $image_name);

            TempImage::create([
                'product_id' => $product->id,
                'image_path' => 'images/'.$image_name,
            ]);
        }
    }

    return redirect()->route('products.index')->with('success', 'Product created successfully!');
}


public function edit($id)
{
    $product = Product::find($id);
    if (empty($product)) {
        return redirect()->route('products.index')->with('error', 'Product not found!');
    }

    $categories = Category::orderBy('name', 'asc')->get();
    $brands = brand::orderBy('name', 'asc')->get();
    $sub_categories = SubCategory::orderBy('name', 'asc')->get();

    return view('admin.products.edit', compact('product','categories','brands','sub_categories'));
}

public function update(Request $request, $id)
{
    $product = Product::find($id);

    if (empty($product)) {
        return redirect()->route('products.index')->with('error', 'Product not found!');
    }

    $request->validate([
        'title'         => 'required|string|max:255',
        'slug'          => 'required|string|max:255|unique:products,slug,' . $product->id,
        'price'         => 'required|numeric',
        'compare_price' => 'nullable|numeric',
        'description'   => 'nullable|string',
        'sku'           => 'required|string|max:255',
        'barcode'       => 'nullable|string|max:255',
        'qty'           => 'nullable|integer',
        'status'        => 'required|in:0,1',
        'category'      => 'required|exists:categories,id',
        'sub_category'  => 'nullable|exists:sub_categories,id',
        'brand'         => 'nullable|exists:brands,id',
        'is_featured'   => 'required|in:yes,no',
        'image'         => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
    ]);

    $product->title           = $request->title;
    $product->slug            = $request->slug;
    $product->description     = $request->description;
    $product->price           = $request->price;
    $product->compare_price   = $request->compare_price;
    $product->sku             = $request->sku;
    $product->barcode         = $request->barcode;
    $product->qty             = $request->qty ?? 0;
    $product->status          = $request->status;
    $product->category_id     = $request->category;
    $product->sub_category_id = $request->sub_category ?? null;
    $product->brand_id        = $request->brand;
    $product->is_featured     = $request->is_featured;
    $product->track_qty       = $request->has('track_qty') ? 'yes' : 'no';

    $product->save();

    return redirect()->route('products.index')->with('success', 'Product updated successfully!');
}

public function destroy($id)
{
    $product = Product::find($id);

    if (empty($product)) {
        return redirect()->route('products.index')->with('error', 'Product not found!');
    }

    $product->delete();

    return redirect()->route('products.index')->with('success', 'Product deleted successfully!');
}
}