<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\StockHistory;
use App\Services\StockService;

class StockController extends Controller
{
    public function index(Request $request){
        $types = StockHistory::select('type')->distinct()->pluck('type');
        $products = Product::latest()->get();
        $logs = StockHistory::when(request('type'), function ($query) {
                    $query->where('type', request('type'));
                })->latest()->paginate(15)->withQueryString();

        return view('admin.stocks.index', compact('products','logs','types'));
    }

    public function update(Request $request, Product $product, StockService $stockService){
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'action' => 'required|in:increase,decrease'
        ]);

        $product = Product::findOrFail($request->product_id);

        $change = $request->action === 'increase' ? $request->quantity : -$request->quantity ;

        $stockService->adjust(
            $product, $change, 'manual'
        );

        return back()->with('Stock Updated Successfully');
    }
}
