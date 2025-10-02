<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subcategory extends Model
{
    use HasFactory;

    protected $table = 'sub_categories'; 
    protected $fillable = ['category_id', 'name', 'slug', 'status', 'image', 'showHome'];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }
}
