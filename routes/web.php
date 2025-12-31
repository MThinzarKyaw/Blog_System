<?php

use App\Http\Controllers\PostController;
use App\Http\Controllers\CommentController;
use App\Models\Post;
use Illuminate\Support\Facades\Route;

// Redirect to Home Page Dashboard
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Dashboard Route
Route::get('/dashboard', function () {
    $posts = Post::with(['user', 'comments.user'])->latest()->get();
    return view('dashboard', compact('posts'));
})->middleware(['auth'])->name('dashboard');

// Auth Middleware
Route::middleware(['auth'])->group(function () {

    // Post Route
    Route::post('/posts', [PostController::class, 'store'])->name('posts.store');

    // Comment Route
    Route::post('/posts/{post}/comments', [CommentController::class, 'store'])->name('comments.store');

    // Delete Comment Route
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');
});

require __DIR__ . '/auth.php';
