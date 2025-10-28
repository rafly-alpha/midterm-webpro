<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\AuthController;

// Halaman login & register
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);
Route::post('/confirm-logout', function () {
    return view('auth.logout');
})->name('logout.confirm')->middleware('auth');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Dashboard (hanya bisa diakses jika login)
Route::get('/dashboard', function () {
    if (auth()->check()) {
        if (auth()->user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        } else {
            return redirect()->route('customer.dashboard');
        }
    }
    return redirect('/login');
})->middleware('auth');

use App\Http\Controllers\DashboardController;
Route::middleware(['auth'])->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'admin'])->middleware('admin')->name('admin.dashboard');
    Route::get('/customer/dashboard', [DashboardController::class, 'customer'])->middleware('customer')->name('customer.dashboard');
});

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminOrderController;
use App\Http\Controllers\CustomerOrderController;
use App\Http\Controllers\ReportsController;


Route::get('/', [MenuController::class, 'welcome'])->name('welcome');

Route::middleware(['auth', 'admin'])->group(function () {
    Route::resource('/admin/categories', CategoryController::class);
    Route::resource('/admin/menus', MenuController::class);
    Route::resource('/admin/orders', AdminOrderController::class);
    Route::resource('/admin/users', UserController::class);
    Route::get('/admin/reports', [ReportsController::class, 'index'])->name('admin.reports');
    Route::get('/admin/dashboard/order-chart', [DashboardController::class, 'getOrderChart'])->name('admin.dashboard.order-chart');
});


Route::middleware(['auth', 'customer'])->group(function () {
    // Order Process
    Route::post('/customer/order/start', [CustomerOrderController::class, 'startOrder'])->name('customer.order.start');
    Route::post('/customer/order/add-item', [CustomerOrderController::class, 'addItemToOrder'])->name('customer.order.add-item');
    Route::get('/customer/order/current', [CustomerOrderController::class, 'getCurrentOrder'])->name('customer.order.current');
    Route::post('/customer/order/complete', [CustomerOrderController::class, 'completeOrder'])->name('customer.order.complete');
    Route::post('/customer/order/cancel', [CustomerOrderController::class, 'cancelOrder'])->name('customer.order.cancel');
    
    // Orders & History
    Route::get('/customer/orders', [CustomerOrderController::class, 'getOrders'])->name('customer.orders');
    Route::get('/customer/history', [CustomerOrderController::class, 'getHistory'])->name('customer.history');
});