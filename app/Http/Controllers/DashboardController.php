<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Order;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function adminDashboard(){
        return view('admin.dashboard', [
            'totalProducts' => Product::count(),
            'totalCategories' => Category::count(),
            'totalOrders' => Order::count(),
            'lowStockProducts' => Product::where('stock','<=', 5)->get(),
            'todayOrders'      => Order::whereDate('created_at', today())->count(),
            'monthlyOrders'    => Order::whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->count(),
        ]);
    }

    public function staffDashboard(){
        return view('staff.dashboard', [
            'productCount' => Product::count(),
            'myOrders' => Order::where('created_by', auth()->id())->count(),
            'lowStockProducts' => Product::where('stock', '<=', 5 )->get(),
        ]);
    }
}
