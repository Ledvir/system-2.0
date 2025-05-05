<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\Administrator;
use App\Http\Middleware\Seller;
use App\Http\Middleware\Warehouseman;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/main', function () {
    return view('content.content');
})->middleware(['auth', 'verified'])->name('main');

Route::get('/dashboard', DashboardController::class)->middleware(['auth', 'verified'])->name('dashboard');

// Notification
Route::post('/notification/get', [NotificationController::class, 'get'])->middleware(['auth', 'verified']);

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth'])->group(function () {
    
    Route::middleware([Warehouseman::class])->group(function () {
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
        Route::get('/item/searchItem', [ItemController::class, 'searchItem']);
        Route::get('/item/listItem', [ItemController::class, 'listItem']);
        Route::get('/item/listPdf', [ItemController::class, 'listPdf']);

        Route::get('/supplier', [SupplierController::class, 'index']);
        Route::post('/supplier/store', [SupplierController::class, 'store']);
        Route::put('/supplier/update', [SupplierController::class, 'update']);
        Route::get('/supplier/selectSupplier', [SupplierController::class, 'selectSupplier']);

        Route::get('/purchase', [PurchaseController::class, 'index']);
        Route::post('/purchase/store', [PurchaseController::class, 'store']);
        Route::put('/purchase/destroy', [PurchaseController::class, 'destroy']);
        Route::get('/purchase/getHeader', [PurchaseController::class, 'getHeader']);
        Route::get('/purchase/getDetails', [PurchaseController::class, 'getDetails']);
    });
    
    Route::middleware([Seller::class])->group(function () {
        Route::get('/customer', [CustomerController::class, 'index']);
        Route::post('/customer/store', [CustomerController::class, 'store']);
        Route::put('/customer/update', [CustomerController::class, 'update']);

        Route::get('/item/searchItemSale', [ItemController::class, 'searchItemSale']);
        Route::get('/item/listItemSale', [ItemController::class, 'listItemSale']);

        Route::get('/sale', [SaleController::class, 'index']);
        Route::post('/sale/store', [SaleController::class, 'store']);
        Route::put('/sale/destroy', [SaleController::class, 'destroy']);
        Route::get('/sale/getHeader', [SaleController::class, 'getHeader']);
        Route::get('/sale/getDetails', [SaleController::class, 'getDetails']);
        Route::get('/sale/pdf/{id}', [SaleController::class, 'pdf']);
    });
    
    Route::middleware([Administrator::class])->group(function () {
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
        Route::get('/item/searchItem', [ItemController::class, 'searchItem']);
        Route::get('/item/listItem', [ItemController::class, 'listItem']);
        Route::get('/item/searchItemSale', [ItemController::class, 'searchItemSale']);
        Route::get('/item/listItemSale', [ItemController::class, 'listItemSale']);
        Route::get('/item/listPdf', [ItemController::class, 'listPdf']);

        Route::get('/supplier', [SupplierController::class, 'index']);
        Route::post('/supplier/store', [SupplierController::class, 'store']);
        Route::put('/supplier/update', [SupplierController::class, 'update']);
        Route::get('/supplier/selectSupplier', [SupplierController::class, 'selectSupplier']);

        Route::get('/purchase', [PurchaseController::class, 'index']);
        Route::post('/purchase/store', [PurchaseController::class, 'store']);
        Route::put('/purchase/destroy', [PurchaseController::class, 'destroy']);
        Route::get('/purchase/getHeader', [PurchaseController::class, 'getHeader']);
        Route::get('/purchase/getDetails', [PurchaseController::class, 'getDetails']);

        Route::get('/customer', [CustomerController::class, 'index']);
        Route::post('/customer/store', [CustomerController::class, 'store']);
        Route::put('/customer/update', [CustomerController::class, 'update']);
        Route::get('/customer/selectCustomer', [CustomerController::class, 'selectCustomer']);

        Route::get('/sale', [SaleController::class, 'index']);
        Route::post('/sale/store', [SaleController::class, 'store']);
        Route::put('/sale/destroy', [SaleController::class, 'destroy']);
        Route::get('/sale/getHeader', [SaleController::class, 'getHeader']);
        Route::get('/sale/getDetails', [SaleController::class, 'getDetails']);
        Route::get('/sale/pdf/{id}', [SaleController::class, 'pdf']);

        Route::get('/role', [RoleController::class, 'index']);
        Route::get('/role/selectRole', [RoleController::class, 'selectRole']);
        
        Route::get('/user', [UserController::class, 'index']);
        Route::post('/user/store', [UserController::class, 'store']);
        Route::put('/user/update', [UserController::class, 'update']);
        Route::put('/user/destroy', [UserController::class, 'destroy']);
        Route::put('/user/restore', [UserController::class, 'restore']);
    });
});

require __DIR__.'/auth.php';
