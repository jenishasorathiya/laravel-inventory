<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;

class CategoryController extends Controller
{
    public function index(){
        $categories= Category::latest()->get();
        return view('admin.categories.index', compact('categories'));
    }

    public function store(Request $request){
        $request->validate([
            'name' => 'required',
            'slug' => 'required|string|unique:categories,slug',
            'description' => 'nullable|string|max:70'
        ]);

        Category::create([
            'name' => $request->name,
            'slug' => $request->slug,
            'description' => $request->description
        ]);

        return back()->with('success' , 'Category Created');
    }

    public function update(Request $request, Category $category){
        $request->validate([
            'name' => 'required',
            'slug' => 'required|string|unique:categories,slug,' . $category->id,
            'description' => 'nullable|string|max:70'
        ]);

        $category->update([
            'name' => $request->name,
            'slug' => $request->slug,
            'description' => $request->description
        ]);

        return back()->with('success' , 'Category Updated');
    }

    public function destroy(Category $category){
        if($category->products()->exists()){
            return back()->withErrors('Category has products and cannot be deleted');
        }

        $category->delete();
        return back()->with('success','Category deleted');
    }

    public function toggleStatus(Category $category){        
        $category->update([
            'is_active' => !$category->is_active
        ]);

        return back()->with('success','Category status updated');
    }
}
