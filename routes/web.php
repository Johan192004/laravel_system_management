<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\AuditController;
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return view('welcome');
});

//Route::get('/users',[UsersController::class,'index'])->name('users.index');
//Route::get('users/{id}',[UsersController::class,'show'])->name('users.show');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/users',[UsersController::class,'index'])->name('users.index');
    Route::get('users/create',[UsersController::class,'create'])->name('users.create');
    Route::post('users',[UsersController::class,'store'])->name('users.store');
    Route::get('users/{id}',[UsersController::class,'show'])->name('users.show');
    Route::get('users/{id}/edit',[UsersController::class,'edit'])->name('users.edit');
    Route::put('users/{id}',[UsersController::class,'update'])->name('users.update');
    Route::delete('users/{id}',[UsersController::class,'destroy'])->name('users.destroy');
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
    Route::get('/audits',[AuditController::class,'index'])->name('audits.index');
    Route::get('audits/{id}/old', [AuditController::class, 'showOld'])->name('audits.show_old');
    Route::get('audits/{id}/new', [AuditController::class, 'showNew'])->name('audits.show_new');
    Route::get('/products',[ProductController::class,'index'])->name('products.index');
    Route::get('/products/create',[ProductController::class,'create'])->name('products.create');
    Route::post('/products',[ProductController::class,'store'])->name('products.store');
});
