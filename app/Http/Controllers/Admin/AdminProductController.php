<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Subcategory;

class AdminProductController extends Controller
{
    public function index()
    {
        $subcategories = Subcategory::with('category')->get();
        $products = Product::with('subcategory.category')->get();

        return view('admin.products', compact('subcategories', 'products'));
    }
 


   public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255', 
        'description' => 'required|string', 
        'subcategory_id' => 'required|exists:subcategories,id',
        'image' => 'required',
        'size'=>'string|max:255',
        'technicalinfo'=>'required |string',
        'recommendedfor'=>'required |string',
        'code'=>'required |string'
    ]);

    // حفظ الصورة في storage/public/image
    $imageName = $request->file('image')->store('image', 'public');

    // إنشاء المنتج
    Product::create([
        'name' => $request->name,
        'subcategory_id' => $request->subcategory_id,
        'image' => $imageName ,
        'size' =>  $request->size,
        'technicalinfo' =>  $request->technicalinfo,
        'recommendedfor' =>  $request->recommendedfor,
        'description' =>  $request->description,
        'code' =>  $request->code,
           

    ]);

    return redirect()->back()->with('success', 'Product created!');
}



    // public function update(Request $request, Product $product)
    // {
    //     $request->validate([
    //         'name' => 'required|string|max:255',
    //         'subcategory_id' => 'required|exists:subcategories,id',
    //         'image'=>'required|image'

    //     ]);

    //     $product->update($request->only('name','subcategory_id'));

    //     return redirect()->back()->with('success', 'Product updated!');
    // }

    // public function destroy(Product $product)
    // {
    //     $product->delete();
    //     return redirect()->back()->with('success', 'Product deleted!');
    // }




    
}
