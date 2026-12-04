<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ViewController;

Route::get('/', [ViewController::class, 'index']);
Route::get('/about', [ViewController::class, 'about']);
Route::get('/blogs', [ViewController::class, 'blogs']);
Route::get('/blog/{id}', [ViewController::class, 'detail'])->name('blog.detail');

// route authentication
Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate']);
Route::post('/logout', [AuthController::class, 'logout']);

// route administrator
Route::get('/dashboard', [PostController::class, 'index'])->middleware('auth');
Route::get('/dashboard/views', [ViewController::class, 'Viewsblogs'])->middleware('auth');
Route::get('/dashboard/detail/{id}', [ViewController::class, 'ViewBlogDetail'])->name('adminblog.detail')->middleware('auth');
Route::get('/dashboard/create', [PostController::class, 'create'])->middleware('auth');
Route::post('/create', [PostController::class, 'store'])->middleware('auth');
Route::get('/dashboard/action', [PostController::class, 'view'])->middleware('auth');
Route::get('/dashboard/action/{id}/edit', [PostController::class, 'edit'])->name('dashboard.edit')->middleware('auth');
Route::put('/update/{id}', [PostController::class, 'update'])->name('dashboard.update')->middleware('auth');
Route::delete('/delete/{id}', [PostController::class, 'delete'])->name('dashboard.delete')->middleware('auth');
