<?php
use App\Http\Controllers\PostController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'index'])->name('home');
Route::get('/post/{post}', [PublicController::class, 'post'])->name('post');
Route::get('/user/{user}', [PublicController::class, 'user'])->name('user');
Route::get('/category/{category}', [PublicController::class, 'category'])->name('category');
Route::middleware('auth')->group(function () {
    Route::post('/post/{post}/comments', [CommentController::class, 'store'])->name('comments.store');
    Route::post('/user/{user}', [PublicController::class, 'follow'])->name('follow');
    Route::post('/post/{post}', [PublicController::class, 'like'])->name('like');
    Route::get('/feed', [PublicController::class, 'feed'])->name('feed');
    Route::resource('/admin/posts', PostController::class);
    Route::resource('/admin/tags', TagController::class);
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
Route::get('/dashboard', fn () => view('dashboard'))->middleware(['auth', 'verified'])->name('dashboard');
Route::view('/secure', 'secure')->middleware(['auth', 'password.confirm'])->name('secure');
require __DIR__.'/auth.php';
