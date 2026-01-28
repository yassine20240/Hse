<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Subcategory;

 
class ProductController extends Controller
{
 
 


public function show($id)
{ 
    $categories = Category::with('subcategories')->get();

    $product = Product::findOrFail($id); 
    return view('products', compact('product','categories' ));
}


}
