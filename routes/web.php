<?php

use Illuminate\Support\Facades\Route;

Route::get('/login', [App\Http\Controllers\AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [App\Http\Controllers\AuthController::class, 'login']);
Route::post('/logout', [App\Http\Controllers\AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/admin/dashboard', function () {
        return view('admin.index');
    })->name('admin.index')->middleware('is_admin');
    Route::get('/', [App\Http\Controllers\BlogController::class, 'welcome'])->name('home');

    Route::get('/blogs/index', [App\Http\Controllers\BlogController::class, 'index'])->name('blogs.index');
    Route::get('/blogs/register', [App\Http\Controllers\BlogController::class, 'create']);
    Route::post('/blogs/store', [App\Http\Controllers\BlogController::class, 'store']);
    Route::get('/blogs/edit/{id}', [App\Http\Controllers\BlogController::class, 'edit']);
    Route::put('/blogs/update/{id}', [App\Http\Controllers\BlogController::class, 'update']);
    Route::delete('blogs/delete/{id}', [App\Http\Controllers\BlogController::class, 'destroy'])->name('blogs.delete');

    Route::get('/user/dashboard', function () {
        return view('user.index');
    })->name('user.index');

    Route::get('/admin/index', [App\Http\Controllers\AdminController::class, 'index'])->name('admin.index');
    Route::get('/admin/edit/{id}', [App\Http\Controllers\AdminController::class, 'edit']);
    Route::put('/admin/update/{id}', [App\Http\Controllers\AdminController::class, 'update']);
});
