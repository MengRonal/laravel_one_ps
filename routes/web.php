supplier<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\PaymentController;

Route::get('/sales', [SaleController::class, 'index'])->name('sales');
Route::get('/sales/create', [SaleController::class, 'create'])->name('sales.create');

Route::post('/sales/store', [SaleController::class, 'store'])->name('sales.store');
Route::get('/sales/report', [SaleController::class, 'report'])->name('sales.report');
Route::get('/sales/print/{id}', [SaleController::class, 'print'])->name('sales.print');
Route::get('/',[ProductController::class, 'Dash'])->name('dashboard');

Route ::get('/product',[ProductController::class,'index'])->name('product');
Route ::get('/product/create',[ProductController::class,'create'])->name('product.create');
Route::post('/product/store',[ProductController::class, 'store'])->name('product.store');
Route::get('/product/edit/{id}',[ProductController::class, 'edit'])->name('product.edit');
Route::post('/product/update/{id}',[ProductController::class, 'update'])->name('product.update');
Route::get('/product/{id}',[ProductController::class , 'delete'])->name('product.delete');

Route::get('/category',[CategoryController::class, 'index'])->name('category');
Route::get('/category/create',[CategoryController::class, 'create'])->name('category.create');
Route::post('/category/store',[CategoryController::class, 'store'])->name('category.store');
Route::get('/category/edit/{id}',[CategoryController::class, 'edit'])->name('category.edit');
Route::post('/category/update/{id}',[CategoryController::class, 'update'])->name('category.update');
Route::get('/category/{id}',[CategoryController::class , 'delete'])->name('category.delete');

Route::get('/customer',[CustomerController::class, 'index'])->name('customer');
Route::get('/customer/create',[CustomerController::class, 'create'])->name('customer.create');
Route::post('/customer/store',[CustomerController::class, 'store'])->name('customer.store');
Route::get('/customer/edit/{id}',[CustomerController::class, 'edit'])->name('customer.edit');
Route::post('/customer/updata/{id}',[CustomerController::class, 'update'])->name('customer.update');
Route::get('/customer/{id}',[CustomerController::class , 'delete'])->name('customer.delete');

Route::get('/supplier',[SupplierController::class,'index'])->name('supplier');
Route::get('/supplier/create',[SupplierController::class ,'create'])->name('supplier.create');
Route::post('/supplier/store',[SupplierController::class, 'store'])->name('supplier.store');
Route::get('/supplier/edit/{id}',[SupplierController::class ,'edit'])->name('supplier.edit');
Route::put('/supplier/update/{id}',[SupplierController::class, 'update'])->name('supplier.update');
Route::get('/supplier/{id}',[SupplierController::class, 'delete'])->name('supplier.delete');

Route::post('/checkout/{id}', [PaymentController::class, 'checkout'])->name('checkout');
Route::get('/verify', [PaymentController::class, 'verifyForm'])->name('verify.form');
Route::post('/verify', [PaymentController::class, 'verifyTransaction'])->name('verify.transaction');
Route::get('/payments/result', [PaymentController::class, 'verifyTransaction'])->name('payments.result');