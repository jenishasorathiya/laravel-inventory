<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Category;
use App\Models\Product;
use App\Models\Order;
use App\Models\User;
use App\Models\Role; 

class ProductController extends Controller
{
    public function index(Request $request){

        $query = Product::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('is_active')) {
            $query->where('is_active', $request->is_active);
        }

        $products= $query->latest()->paginate(10)->withQueryString();
        $categories = Category::where('is_active', 1)->get();

        if(auth()->user()->role->name === 'admin'){
            return view('admin.products.index', compact('products','categories'));
        } else {
            return view('staff.products.index', compact('products','categories'));
        }
    }

    public function store(Request $request){
        $request->validate([
            'name' => 'required',        
            'sku' => 'nullable|string|unique:products,sku',    
            'category_id'=>'required|exists:categories,id',
            'price'=>'required|numeric|min:0',
            'stock'=>'nullable|integer|min:0',
            'image'=>'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $sku = $request->sku ?? 'SKU-' . strtoupper(Str::random(8));

        $imagePath = null;
        if($request->hasFile('image')){
            $imagePath = $request->file('image')->store('products', 'public');
        }

        Product::create([
            'name' => $request->name,
            'sku' => $sku,
            'category_id' => $request->category_id,
            'price' => $request->price,
            'stock' => $request->stock,
            'image' => $imagePath
        ]);

        return back()->with('success' , 'Product Created');
    }

    public function show(Product $product)
    {
        $product = Product::with('category')->findOrFail($product->id);
        $previous = Product::where('id', '<', $product->id)->orderBy('id', 'desc')->first();
        $next = Product::where('id', '>', $product->id)->orderBy('id', 'asc')->first();

        if(auth()->user()->role->name === 'admin'){
            return view('admin.products.show', compact('product','previous','next'));
        } else {
            return view('staff.products.show', compact('product','previous','next'));
        }
        
    }

    public function update(Request $request, Product $product){

        $request->validate([
            'name' => 'required',        
            'sku' => 'nullable|string|unique:products,sku,' . $product->id,    
            'category_id' =>'required|exists:categories,id',
            'price' =>'required|numeric|min:0',
            'stock' =>'nullable|integer|min:0',
            'image' =>'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $imagePath = $product->image;
        if($request->hasFile('image')){
            $imagePath = $request->file('image')->store('products', 'public');
        }

        $product->update([
            'name' => $request->name,
            'sku' => $request->sku,
            'category_id' => $request->category_id,
            'price' => $request->price,
            'stock' => $request->stock,
            'image' => $imagePath
        ]);

        return back()->with('success' , 'Product Updated');
    }

    public function destroy(Product $product){

        if(auth()->user()->role->name !== 'admin'){
            abort(403, 'Unauthorized');
        }

        $product->delete();
        return back()->with('success','Product deleted');
    }

    public function toggleStatus(Product $product){   
        
        if(auth()->user()->role->name !== 'admin'){
            abort(403, 'Unauthorized');
        }
        
        $product->update([
            'is_active' => !$product->is_active
        ]);

        return back()->with('success','Product status updated');
    }
}
