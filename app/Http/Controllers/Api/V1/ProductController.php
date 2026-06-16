<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{
    public function index()
    {
        $product = Product::with('category')->latest()->get();

        return response()->json([
            'success' => true,
            'data' => $product
        ]);
    }


    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',    
            'category_id'=>'required|exists:categories,id',
            'price'=>'required|numeric|min:0',
            'sku' => 'nullable|string|unique:products,sku'
        ]);

        $sku = $request->sku ?? 'SKU-' . strtoupper(Str::random(8));

        $product = Product::create([
            'name' => $request->name,
            'category_id' => $request->category_id,
            'price' => $request->price,
            'sku' => $sku,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Product Created Succesfully',
            'product' => $product
        ], 201);
    }


    public function show(string $id)
    {
        $product = Product::with('category')->find($id);

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $product
        ]);
    }


    public function update(Request $request, string $id)
    {
        $product = Product::with('category')->find($id);

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found'
            ], 404);
        }

        $request->validate([
            'name' => 'required|string|max:255',    
            'category_id'=>'required|exists:categories,id',
            'price'=>'required|numeric|min:0',
            'sku' => 'nullable|string|unique:products,sku,' . $product->id
        ]);

        $sku = $request->sku ?? 'SKU-' . strtoupper(Str::random(8));

        $product->update([
            'name' => $request->name,
            'category_id' => $request->category_id,
            'price' => $request->price,
            'sku' => $sku,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Product Updated Succesfully',
            'product' => $product
        ]);

    }


    public function destroy(string $id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found'
            ], 404);
        }

        $product->delete();

        return response()->json([
            'success' => true,
            'message' => 'Product Deleted Successfully'
        ]);
    }
}
