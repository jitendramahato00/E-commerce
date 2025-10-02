<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\brand;

class BrandController extends Controller
{
    //
    public function index(Request $request){
        $brands = brand::orderBy('id','asc');
        if(!empty($request->search)){
            $brands->where('name','like','%'.$request->search.'%');
        }
        $brands = $brands->paginate(10);
        return view('admin.brands.list',compact('brands'));
    }

    public function create(){
        return view ('admin.brands.create');
    }

    public function store(Request $request){
        $request->validate([
            'name'=>'required|unique:brands,name',
            'slug'=>'required|unique:brands,slug',
            'status'=>'required|in:active,inactive',
        ]);

        //data insert
        brand::create([
            'name' => $request->name,
            'slug' => $request->slug,
           'status' => $request->status === 'active' ? 1 : 0,
        ]);
        return redirect()->route('brands.index')->with('success','Brand created successfully');
    }
     public function edit($Id,Request $request){
        $brand= brand::find($Id);
        if(empty($brand)){
            return redirect()->route('brands.index')->with('error','Brand not found');

        }
        return view('admin.brands.edit',compact('brand'));
     }

     public function update($Id, Request $request){
        $brand = brand::find($Id);
        if(empty($brand)){
            return redirect()->route('brands.index')->with('error','Brand not found');
        }
        $request->validate([
            'name'=>'required|unique:brands,name,'.$brand->id,
            'slug'=>'required|unique:brands,slug,'.$brand->id,
            'status'=>'required|in:active,inactive',
        ]);
        //data update
        $brand->name=$request->name;
        $brand->slug=$request->slug;
        $brand->status=$request->status === 'active' ? 1 : 0;
        $brand->save();
        return redirect()->route('brands.index')->with('success','Brand updated successfully');
     }

     public function destroy($id){
        $brand= brand::find($id);
        if(empty($brand)){
            return redirect()->route('brands.index')->with('error','Brand not found');
        }
        $brand->delete();
        return redirect()->route('brands.index')->with('success','Brand deleted successfully');
     }
}
