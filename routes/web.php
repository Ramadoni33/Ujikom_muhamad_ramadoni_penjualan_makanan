<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\SaleItemController;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Sale;

Route::get('/dashboard', function () {
    $totalProducts = Product::count();
    $totalCustomers = Customer::count();
    $totalSales = Sale::count();
    $totalRevenue = Sale::sum('total_amount');
    $recentSales = Sale::with('customer')->orderBy('created_at', 'desc')->take(5)->get();

    return view('layouts.dashboard', compact('totalProducts', 'totalCustomers', 'totalSales', 'totalRevenue', 'recentSales'));
});

Route::resource('users', UserController::class);
Route::resource('customers', CustomerController::class);
Route::resource('penjualan', SaleController::class);
Route::resource('products', ProductController::class);
Route::resource('sale-items', SaleItemController::class);
