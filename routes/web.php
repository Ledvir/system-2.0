<?php

use App\Http\Controllers\CategoryController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dashboard');
});

Route::get('/category', [CategoryController::class, 'index']);
Route::post('/category/store', [CategoryController::class, 'store']);
Route::put('/category/update', [CategoryController::class, 'update']);
Route::put('/category/destroy', [CategoryController::class, 'destroy']);
Route::put('/category/restore', [CategoryController::class, 'restore']);
