<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CommentController;

Route::get('/', function () {
    return view('welcome');
});
Route::resource('posts', PostController::class);

// Rutas para los comentarios
Route::post('posts/{post}/comments', [CommentController::class, 'store'])->name('comments.store');