<?php




namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Subcategory;
use App\Models\Category;
// use App\Models\Category;
class AdminSubcategoriesController extends Controller
{
    
 

    public function show()
    {
        $categories = Category::all();
        $subcategories = Subcategory::with('category')->get();
        // return view('admin.subcategories', compact('subcategories,subcategories'));
        return view('admin.subcategories', compact('categories', 'subcategories'));

    }




     public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|min:2|max:50|unique:subcategories',
            'category_id' => 'required|exists:categories,id'
        ]);

        Subcategory::create([
            'name' => $request->name,
            'category_id' => $request->category_id
        ]);

        return redirect()->route('admin.subcategories')->with('success', 'Subcategory added successfully!');
    }


public function destroy(Subcategory $sub)
{
    $sub->delete();
    return redirect()->back()->with('success', 'Subcategory deleted!');
}







 public function update(Request $request, Subcategory $sub)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
        ]);

        $sub->update([
            'name' => $request->name,
            'category_id' => $request->category_id,
        ]);

        return redirect()->back()->with('success', 'Subcategory updated!');
    }





}
