<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
  
    
public function index()
{
    $categories = Category::with('subcategories')->get();

    return view(' app', compact('categories'));
}



    public function show($id)
    {
        $category = Category::with('subcategories')->findOrFail($id);
        return view('app', compact('category'));
    }


  

}


