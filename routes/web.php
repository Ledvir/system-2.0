<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\RolController;
use App\Http\Controllers\SupplierController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dashboard');
});

Route::get('/category', [CategoryController::class, 'index']);
Route::post('/category/store', [CategoryController::class, 'store']);
Route::put('/category/update', [CategoryController::class, 'update']);
Route::put('/category/destroy', [CategoryController::class, 'destroy']);
Route::put('/category/restore', [CategoryController::class, 'restore']);
Route::get('/category/selectCategory', [CategoryController::class, 'selectCategory']);

Route::get('/item', [ItemController::class, 'index']);
Route::post('/item/store', [ItemController::class, 'store']);
Route::put('/item/update', [ItemController::class, 'update']);
Route::put('/item/destroy', [ItemController::class, 'destroy']);
Route::put('/item/restore', [ItemController::class, 'restore']);

Route::get('/customer', [CustomerController::class, 'index']);
Route::post('/customer/store', [CustomerController::class, 'store']);
Route::put('/customer/update', [CustomerController::class, 'update']);

Route::get('/supplier', [SupplierController::class, 'index']);
Route::post('/supplier/store', [SupplierController::class, 'store']);
Route::put('/supplier/update', [SupplierController::class, 'update']);

Route::get('/rol', [RolController::class, 'index']);