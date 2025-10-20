<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function listingProducts()
    {
        // Retrieve all products and their category
        $allProducts = Product::with('productCategory')->get();
        $isAdmin = auth()->check() && auth()->user()->role === 'admin';
        
        return view('dashboard', compact('allProducts', 'isAdmin'));
    }

    public function showProduct($id)
    {
        $product = Product::findOrFail($id); //find product or return 404 if not found
    
        return view('product.details', compact('product'));
    }
    
    public function showProductsByCategory($id, Request $request)
    {
        $category = Category::findOrFail($id);
        $products = Product::where('categories_id', $id)->get();

        return view('product.category', compact('category', 'products'));
    }

    //search method part
    public function search(Request $request)
    {
        //get search query from the request by the user
        $query = $request->input('query'); 
        $products = Product::where('name', 'like', '%' . $query . '%')->get();

        return view('product.results', compact('products', 'query'));
    }

    public function create()
    {
        $categories = Category::all(); 
        return view('product.create', compact('categories')); //pass categories to the view
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' =>'required|string|max:1000',
            'price' => 'required|numeric|min:0',
            'brand' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'categories_id' => 'required|exists:categories,id',
        ]);

        //image upload
        $imagePath = null;
        if($request->hasFile('image')){
            
            $imagePath = $request->file('image')->store('products', 'public');
           
        }

        Product::create([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'brand' => $request->brand, 
            'image_URL' => $imagePath,
            'categories_id' => $request->categories_id,
        ]);
        return redirect()->route('dashboard')->with('success', 'Product created successfully!');
    }

    public function adminEdit($id)
    {
        $product = Product::findOrFail($id);
        $category = Category::all();
        return view('product.edit', compact('product' ,'category'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|max:255',
            'description' => 'required',
            'price' => 'required|numeric',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif:2048',
        ]);

        $product = Product::findOrFail($id);

        // Handle image upload if exists
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
            $product->image_URL = $imagePath;
        }
        // Update the product details
        $product->update([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'image_URL' => $imagePath,
        ]);

        return redirect()->route('dashboard')->with('success', 'Product updated successfully!');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()->route('dashboard')->with('success', 'Product deleted successfully!');
    }
}


