
<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\RecipeController;
use App\Http\Controllers\RecipePageController;
use Illuminate\Support\Facades\Route;

// Halaman utama
Route::get('/', [RecipePageController::class, 'index'])
    ->name('recipes.index');

// Halaman detail resep
Route::get('/resep/{slug}', [RecipePageController::class, 'show'])
    ->name('recipes.show');

// Admin Authentication
Route::middleware('guest')->group(function () {

    Route::get('/admin/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/admin/login', [AuthController::class, 'login'])
        ->name('admin.login.submit');

});

// Admin Dashboard dan CRUD
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    // CRUD Recipes
    Route::resource('recipes', RecipeController::class)
        ->except(['show']);

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

});
