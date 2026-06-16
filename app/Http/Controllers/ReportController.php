<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StockHistory;
use App\Models\Order;
use App\Models\Category;
use App\Models\Product;
use App\Models\OrderItem;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;



class ReportController extends Controller
{
    public function index(){
        return view('admin.reports.index');
    }

    public function stock(){
        $products = Product::with('category')->orderBy('stock','asc')->get();
        return view('admin.reports.stock', compact('products'));
    }

    public function sales(Request $request){
        $query = Order::where('status','completed');

        if($request->form && $request->to){
            $query->whereBetween('created_at', [$request->form , $request->to]);
        }

        $orders = $query->latest()->get();
        $sumTotal = $orders->sum('total_amount');
        return view('admin.reports.sales', compact('orders','sumTotal'));
    }

    public function category(){
        $categories = Category::with('products')->get();

        $report = $categories->map(function ($category){
            $totalProducts = $category->products->count();
            $totalStock = $category->products->sum('stock');
            $totalSales = 0;          

            foreach($category->products as $product){
                $totalSales += $product->orderItems()->whereHas('order',function($q){
                    $q->where('status','completed');
                })->sum('subtotal');
            }

            return[
                'name' => $category->name,
                'total_products' => $totalProducts,
                'total_stock' => $totalStock,
                'total_sales' => $totalSales,
            ];
        });

        return view('admin.reports.category', compact('report'));
    }

    public function exportStockPdf(){
        $products = Product::with('category')->orderBy('stock','asc')->get();
        $pdf = Pdf::loadView('admin.reports.stockpdf', compact('products'));
        return $pdf->download('stock-report.pdf');
    }

    public function exportSalesPdf(Request $request)
    {
        $query = Order::where('status', 'completed');
        $orders = $query->latest()->get();
        $sumTotal = $orders->sum('total_amount');
        $pdf = Pdf::loadView('admin.reports.salespdf', compact('orders', 'sumTotal'));
        return $pdf->download('sales-report-' . now()->format('Y-m-d') . '.pdf');
    }

    public function exportCategoryPdf(){
        $categories = Category::with('products')->get();

        $report = $categories->map(function ($category){
            $totalProducts = $category->products->count();
            $totalStock = $category->products->sum('stock');
            $totalSales = 0;          

            foreach($category->products as $product){
                $totalSales += $product->orderItems()->whereHas('order',function($q){
                    $q->where('status','completed');
                })->sum('subtotal');
            }

            return[
                'name' => $category->name,
                'total_products' => $totalProducts,
                'total_stock' => $totalStock,
                'total_sales' => $totalSales,
            ];
        });

        $pdf = Pdf::loadView('admin.reports.categorypdf', compact('report'));
        return $pdf->download('category-report-' . now()->format('Y-m-d') . '.pdf');
    }

    public function exportStockExcel(){
        $products = Product::with('category')->orderBy('stock','asc')->get();
        $filename = "stock-report.csv";

        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        $columns = ['Product Name', 'Category', 'Stock', 'Status'];

        $callback = function() use ($products, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($products as $product) {
                fputcsv($file, [
                    $product->name,
                    $product->category->name ?? '-',
                    $product->stock,
                    $product->stock <= 5 ? 'Low' : 'OK',
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportSalesExcel(){
        $query = Order::where('status', 'completed');
        $orders = $query->latest()->get();

        $filename = "sales-report.csv";

        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        $columns = ['Order ID', 'Customer', 'Total Amount', 'Status'];

        $callback = function() use ($orders, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($orders as $order) {
                fputcsv($file, [
                    $order->id,
                    $order->user->name,
                    $order->total_amount,
                    ucfirst($order->status),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportCategoryExcel(){
        $categories = Category::with('products')->get();

        $reports = $categories->map(function ($category){
            $totalProducts = $category->products->count();
            $totalStock = $category->products->sum('stock');
            $totalSales = 0;          

            foreach($category->products as $product){
                $totalSales += $product->orderItems()->whereHas('order',function($q){
                    $q->where('status','completed');
                })->sum('subtotal');
            }

            return[
                'name' => $category->name,
                'total_products' => $totalProducts,
                'total_stock' => $totalStock,
                'total_sales' => $totalSales,
            ];
        });

        $filename = "category-report.csv";

        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        $columns = ['Category Name', 'Total Products', 'Total Stock', 'Total Sales'];

        $callback = function() use ($reports, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($reports as $key => $report) {
                fputcsv($file, [
                    $report['name'],
                    $report['total_products'],
                    $report['total_stock'],
                    $report['total_sales'],
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
