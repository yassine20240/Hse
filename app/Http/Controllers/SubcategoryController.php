<?php

namespace App\Http\Controllers;

use App\Models\Subcategory;
use App\Models\Category;

class SubcategoryController extends Controller
{
    public function show($id)
    {
    $categories = Category::with('subcategories')->get();

        $subcategory = Subcategory::with('products')->findOrFail($id);
        return view('subproduct', compact('subcategory','categories'));
    }




    
}
