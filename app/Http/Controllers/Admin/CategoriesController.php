<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CategoriesController extends Controller
{
    public function store(Request $request)
    {
        //validtion of the name
        $request->validate([
            'name' => 'required|unique:categories,name|max:255',
        ]);

        //create a new category
        Category::create([
            'name' => $request->name,
        ]);
        return redirect()->route('product.edit', ['id' => $request->product_id])->with('success', 'Category added successfully!');
    }

    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();
        return redirect()->route('product.edit', ['id' => $category->product_id])->with('success', 'Category deleted successfully!');
    }
}
