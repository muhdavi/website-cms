<?php

use App\Http\Controllers\Api\Admin\CategoryController;
use App\Http\Controllers\Api\Admin\DashboardController;
use App\Http\Controllers\Api\Admin\LoginController;
use App\Http\Controllers\Api\Admin\MenuController;
use App\Http\Controllers\Api\Admin\PostController;
use App\Http\Controllers\Api\Admin\SliderController;
use App\Http\Controllers\Api\Admin\TagController;
use App\Http\Controllers\Api\Admin\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// group route with prefix "admin"
Route::prefix('admin')->group(function () {

    // route login
    Route::post('/login', [LoginController::class, 'index']);

    // group route with middleware "auth"
    Route::group(['middleware' => 'auth:api'], function () {

        // data user
        Route::get('/user', [LoginController::class, 'getUser']);

        // refresh token JWT
        Route::get('/refresh', [LoginController::class, 'refreshToken']);

        // logout
        Route::post('/logout', [LoginController::class, 'logout']);

    });

    // Tags
    Route::apiResource('/tags', TagController::class);

    // Category
    Route::apiResource('/categories', CategoryController::class);

    // Posts
    Route::apiResource('/posts', PostController::class);

    // Menus
    Route::apiResource('/menus', MenuController::class);

    // Sliders
    Route::apiResource('/sliders', SliderController::class);

    // Users
    Route::apiResource('/users', UserController::class);

    // dashboard
    Route::get('/dashboard', [DashboardController::class, 'index']);

});
