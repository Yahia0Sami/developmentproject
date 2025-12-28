<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // For handling file uploads

class ProductController extends Controller
{
    // You should use middleware here to ensure only 'storeadmin' can access these routes.
    // public function __construct() {
    //     $this->middleware('auth');
    //     $this->middleware('role:storeadmin'); 
    // }

    public function index()
    {
        $products = Product::orderBy('name')->paginate(10);
        return view('admin.products.index', compact('products'));
    }

    // Show the form for creating a new product (Create)
    public function create()
    {
        return view('admin.products.create');
    }

    // Store a newly created product (Store)
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0.01',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
        
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
            $data['image_path'] = $path;
        }

        Product::create($data);
        return redirect()->route('admin.products.index')->with('success', 'Product created successfully.');
    }

    // Show the form for editing the specified product (Edit)
    public function edit(Product $product)
    {
        return view('admin.products.edit', compact('product'));
    }

    // Update the specified product in storage (Update)
    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0.01',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($request->hasFile('image')) {
            // Delete old image
            if ($product->image_path) {
                Storage::delete(str_replace('storage/', 'public/', $product->image_path));
            }
            $path = $request->file('image')->store('products', 'public');
            $data['image_path'] = $path;

        }

        $product->update($data);

        return redirect()->route('admin.products.index')->with('success', 'Product updated successfully.');
    }

    // Remove the specified product from storage (Destroy)
    public function destroy(Product $product)
    {
        if ($product->image_path) {
            Storage::delete(str_replace('storage/', 'public/', $product->image_path));
        }
        
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Product deleted successfully.');
    }
}