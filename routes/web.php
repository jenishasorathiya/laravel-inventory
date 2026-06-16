<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\ReportController;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::get('/forgot-password', [AuthController::class, 'forgotPasswordForm']);
Route::post('/forgot-password', [AuthController::class, 'sendResetLink']);

Route::get('/reset-password/{token}', [AuthController::class, 'resetPasswordForm']);
Route::post('/reset-password', [AuthController::class, 'resetPassword']);


Route::middleware(['auth'])->group(function () {
    Route::get('/change-password', [AuthController::class, 'changePasswordForm'])->name('change-password');
    Route::post('/change-password', [AuthController::class, 'changePassword']);
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

Route::middleware(['auth','role:admin'])->group(function () {

    Route::get('/admin/dashboard', [DashboardController::class, 'adminDashboard']);

    Route::resource('categories', CategoryController::class);
    Route::patch('/categories/{category}/toggle', [CategoryController::class, 'toggleStatus'])->name('categories.toggle');

    Route::resource('products', ProductController::class)->names('admin.products');
    Route::patch('products/{product}/toggle', [ProductController::class, 'toggleStatus'])->name('admin.products.toggle');

    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::patch('/users/{user}/toggle', [UserController::class, 'toggleStatus'])->name('users.toggle');

    Route::get('stocks', [StockController::class, 'index'])->name('admin.stocks.index');
    Route::post('stocks', [StockController::class, 'update'])->name('admin.products.stock');

    Route::resource('orders', OrderController::class)->names('admin.orders')->only(['index','create','store','show','destroy']);
    Route::patch('/orders/{order}/complete', [OrderController::class, 'complete'])->name('admin.orders.complete');

    Route::prefix('reports')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('admin.reports');
        Route::get('/stock', [ReportController::class, 'stock'])->name('admin.stock');
        Route::get('/sales', [ReportController::class, 'sales'])->name('admin.sales');
        Route::get('/category', [ReportController::class, 'category'])->name('admin.category');
        
        Route::get('/stockpdf', [ReportController::class, 'exportStockPdf'])->name('export.stockPdf');
        Route::get('/stockexcel', [ReportController::class, 'exportStockExcel'])->name('export.stockExcel');

        Route::get('/salespdf', [ReportController::class, 'exportSalesPdf'])->name('export.salesPdf');
        Route::get('/salesexcel', [ReportController::class, 'exportSalesExcel'])->name('export.salesExcel');

        Route::get('/categorypdf', [ReportController::class, 'exportCategoryPdf'])->name('export.categoryPdf');
        Route::get('/categoryexcel', [ReportController::class, 'exportCategoryExcel'])->name('export.categoryExcel');
    });

    Route::get('/notifications/read/{id}', function ($id) {
        auth()->user()->notifications()->where('id', $id)->update(['read_at' => now()]);
        return back();
    })->name('notifications.read'); 
});

Route::middleware(['auth','role:staff'])->prefix('staff')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'staffDashboard']);
    Route::resource('products', ProductController::class)->names('staff.products')->except(['destroy']);
    Route::resource('orders', OrderController::class)->names('staff.orders')->only(['index','create','store','show']);
});
