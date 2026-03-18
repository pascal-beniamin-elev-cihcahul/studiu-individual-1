<?php
 
namespace App\Http\Controllers;
 
use App\Models\Product;
use Illuminate\Http\Request;
 
class ProductController extends Controller
{
    public function index()
    {
        $products = Product::orderBy('name')->get();
        return view('products.index', compact('products'));
    }

    public function show($id)
    {
        $product = Product::findOrFail($id);
        return view('products.show', compact('product'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $validate = $request->validate([
            'name'      => 'required|string|max:255',
            'price'      => 'required|numeric|min:0',
            'stock'      => 'required|integer|min:0',
            'category' => 'required|string',
            'description' => 'nullable|string'
        ]);

        Product::create($validate);

        return redirect()->route('products.index')->with('success', 'Success Add Product');
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);
 
        $validate = $request->validate([
            'name'      => 'required|string|max:255',
            'price'      => 'required|numeric|min:0',
            'stock'      => 'required|integer|min:0',
            'category' => 'required|string',
            'description' => 'nullable|string'
        ]);
 
        $product->update($validate);
 
        return redirect()->route('products.index')->with('success', 'Success Update Product');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        $product->delete();
 
        return redirect()->route('products.index')->with('success', 'Success Delete Product');
    }
}