<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\UserAdminController;

Route::get('/', function () {
    return view('welcome');
});

// Rutas para Productos (CRUD completo)
Route::resource('products', ProductController::class);

// Rutas para Categorías
Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');

// Rutas para Usuarios Internos
Route::get('/users-admin', [UserAdminController::class, 'index'])->name('users-admin.index');
Route::get('/users-admin/create', [UserAdminController::class, 'create'])->name('users-admin.create');
Route::post('/users-admin', [UserAdminController::class, 'store'])->name('users-admin.store');


