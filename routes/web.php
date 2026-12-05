<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminOrderController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;




Route::get('/', function () {
    return redirect('/login');
});


Route::get('login',[AuthController::class,'showlogin'])->name('login');
Route::post('login',[AuthController::class,'login'])->name('login.post');
Route::post('logout',[AuthController::class,'logout'])->name('logout');

Route::get('/admin/dashbord',[AdminController::class,'dashbord'])->name('admin.dashbord');
Route::get('/admin/report/sales',[AdminController::class,'salesReport'])->name('admin.sales');

Route::get('/admin/orders',[AdminOrderController::class,'index'])->name('admin.orders.index');
Route::get('/admin/orders/(id)',[AdminOrderController::class,'show'])->name('admin.orders.show');
Route::put('/admin/orders/(id)',[AdminOrderController::class,'update'])->name('admin.orders.update');


Route::resource('products', ProductController::class);

Route::get('/customer/dashbord',[CustomerController::class,'dashbord'])->name('customer.dashbord');
Route::get('/customer/products',[CustomerController::class,'products'])->name('customer.products');

Route::get('/cart',[CartController::class,'index'])->name('customer.cart');
Route::post('/cart/add{productId}',[CartController::class,'add'])->name('cart.add');
Route::put('/cart/update/{cartId}',[CartController::class,'update'])->name('cart.update');
Route::delete('/cart/remove/{cartId}',[CartController::class,'remove'])->name('cart.remove');

Route::get('/checkout',[OrderController::class,'checkout'])->name('customer.checkout');
Route::post('/checkout/process',[OrderController::class,'processCheckout']) ->name('checkout.process');
Route::get('/order/confirmation/{orderId}',[OrderController::class,'confirmation']) ->name('customer.order.confirmation');
Route::get('/orders',[OrderController::class,'orders']) ->name('customer.orders');
Route::get('/orders{orderId}',[OrderController::class,'orderDetail']) ->name('customer.orders.show');


