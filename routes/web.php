<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArticleController;

// 1. Change this to redirect to your articles (instead of the Welcome page)
Route::get('/', function () {
    return redirect()->route('articles.index');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// 2. THIS IS THE MISSING LINE causing the 404 error
Route::resource('articles', ArticleController::class)->middleware(['auth']);

require __DIR__.'/auth.php';