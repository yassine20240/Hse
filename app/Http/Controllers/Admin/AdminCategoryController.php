<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;

class AdminCategoryController extends Controller
{

  public function show()
    {
        $categories = Category::all();
        return view('admin.dashboard', compact('categories'));
    }



    public function create()
    {
         return view('admin.create_category'); 
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
        ]);

        Category::create([
            'name' => $request->name,
        ]);

        return redirect()->route('admin.dashboard')->with('success','success');
    }

 
   
public function update(Request $request, Category $category)
{
    $request->validate([
        'name' => 'required|string|max:255'
    ]);

    $category->update($request->only('name'));

    return redirect()->back()->with('success', 'Category updated!');
}



public function destroy(Category $category)
{
    $category->delete();

    return redirect()->back()->with('success', 'Category deleted!');
}












}
