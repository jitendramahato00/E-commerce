<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\admin\AdminLoginController;
use App\Http\Controllers\admin\HomeController;
use App\Http\Controllers\admin\CategoryController;
use App\Http\Controllers\admin\SubCategoryController;
use App\Http\Controllers\admin\BrandController;
use App\Http\Controllers\admin\ProductController;
use App\Http\Controllers\admin\ProductSubcategoryController;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\ShopController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Frontend Routes
Route::get('/', [App\Http\Controllers\FrontController::class, 'index'])->name('front.home');
Route::get('/shop/{categoryshop?}/{subcategoryshop?}', [ShopController::class, 'index'])->name('front.shop');






Route::group(['prefix'=>'admin'],function(){
    Route::group(['middleware'=>'admin.guest'],function(){
        Route::get('/login',[AdminLoginController::class, 'index'])->name('admin.login');
        Route::post('/authenticate',[AdminLoginController::class, 'authenticate'])->name('admin.authenticate');
    });

    Route::group(['middleware'=>'admin.auth'],function(){
        // Admin Dashboard Route
        Route::get('/dashboard',[HomeController::class, 'index'])->name('admin.dashboard');
        Route::get('/logout',[HomeController::class, 'logout'])->name('admin.logout');

        // Category Routes
        Route::get('/category/create',[CategoryController::class, 'create'])->name('category.create');
        Route::post('/category/store',[CategoryController::class, 'store'])->name('categories.store');
        Route::get('/categories/{category}/edit',[CategoryController::class, 'edit'])->name('categories.edit');
        Route::put('/categories/{category}/update',[CategoryController::class, 'update'])->name('categories.update');
       Route::delete('/categories/{id}/delete',[CategoryController::class, 'destroy'])->name('categories.destroy');
        Route::get('/category',[CategoryController::class, 'index'])->name('category.index');

        // SubCategory Routes
        Route::get('/subcategory/create',[SubCategoryController::class, 'create'])->name('subcategory.create');
        Route::post('/subcategory/store',[SubCategoryController::class, 'store'])->name('subcategories.store');
        Route::get('/subcategories',[SubCategoryController::class, 'index'])->name('subcategories.index');
       Route::get('/subcategories/{subcategory}/edit',[SubCategoryController::class, 'edit'])->name('subcategories.edit');
       Route::put('/subcategories/{subcategory}/update',[SubCategoryController::class, 'update'])->name('subcategories.update');
       Route::delete('/subcategories/{id}/delete',[SubCategoryController::class, 'destroy'])->name('subcategories.destroy');

     //brands routes
     Route::get('/brand/create',[BrandController::class,'create'])->name('brand.create');
     Route::post('/brand/store',[BrandController::class,'store'])->name('brands.store');
        Route::get('/brands',[BrandController::class,'index'])->name('brands.index');
        Route::get('/brands/{brand}/edit',[BrandController::class,'edit'])->name('brands.edit');
        Route::put('/brands/{brand}/update',[BrandController::class,'update'])->name('brands.update');
        Route::delete('/brands/{id}/delete',[BrandController::class, 'destroy'])->name('brands.destroy');
        

     //product routes
      Route::get('/product/create',[ProductController::class,'create'])->name('product.create');
        Route::post('/product/store',[ProductController::class,'store'])->name('products.store');
        Route::get('/products',[ProductController::class,'index'])->name('products.index');
        Route::get('/products/{product}/edit',[ProductController::class,'edit'])->name('products.edit');
         Route::put('/products/{product}/update',[ProductController::class,'update'])->name('products.update');
        Route::delete('/products/{id}/delete',[ProductController::class, 'destroy'])->name('products.destroy');

       
       
       
       
       
       
       
       
        //dynamic subcategory route
      Route::get('/product-productsubcategory',[ProductSubcategoryController::class, 'index'])->name('product.productsubcategory.index');
      





    });
});

