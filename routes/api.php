<?php
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;
Route::get('/posts', [PublicController::class, 'index']);
