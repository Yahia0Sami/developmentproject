<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CalorieCalculatorController;
use App\Http\Controllers\WorkoutRecommendationController;

use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\WorkoutController;
use App\Models\Order;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('')->name('admin.')->group(function () {
    Route::resource('products', ProductController::class);
    Route::resource('orders', OrderController::class);
    Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])
    ->name('orders.updateStatus');
    Route::get('dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
});

Route::resource('workouts', WorkoutController::class);

Route::get('/calories', [CalorieCalculatorController::class, 'create'])->name('calories.create');
Route::post('/calories', [CalorieCalculatorController::class, 'store'])->name('calories.store');
Route::get('/workout-recommendations', [WorkoutRecommendationController::class, 'index'])
    ->name('workout_recommendations.index');