<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'price',
        'compare_price',
        'category_id',
        'sub_category_id',
        'brand_id',
        'is_featured',
        'sku',
        'barcode',
        'track_qty',
        'qty',
        'status',
    ];

    // ✅ Category relationship
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    // ✅ SubCategory relationship
    public function subCategory()
    {
        return $this->belongsTo(SubCategory::class, 'sub_category_id');
    }

    // ✅ Brand relationship
    public function brand()
    {
        return $this->belongsTo(Brand::class, 'brand_id');
    }

    public function tempImages()
{
    return $this->hasMany(TempImage::class);
}
// App/Models/Product.php

public function images()
{
    return $this->hasMany(TempImage::class, 'product_id');
}




}