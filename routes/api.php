<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PostsController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
    return $request->user();
});

Route::group(['middleware' => ['api', 'auth:sanctum']], function () {
    // Route::apiResource('users', UserController::class);
    Route::apiResource('posts', PostsController::class);
    Route::apiResource('categories', CategoryController::class);
});

require __DIR__.'/auth.php';
