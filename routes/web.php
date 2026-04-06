<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\FoodController;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\RoleMiddleware; // <-- import the class

// Welcome page
Route::get('/', function () {
    return view('welcome');
}); 

// Shared dashboard (role-based content handled in Blade)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

// Profile routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin: full CRUD
Route::middleware(['auth', RoleMiddleware::class.':admin'])->group(function () {
    Route::resource('foods', FoodController::class);
});

// User: view-only
Route::middleware(['auth', RoleMiddleware::class.':user'])->group(function () {
    Route::get('/user/foods', [FoodController::class, 'userIndex'])->name('user.food');
});

require __DIR__.'/auth.php';
