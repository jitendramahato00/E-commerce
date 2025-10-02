<?php

function getcategories(){
    return \App\Models\Category::orderby('name','asc')
    ->with('sub_category')
    ->orderBy('id', 'DESC')
    ->where('showHome','yes')
    ->get();
}
