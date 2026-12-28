<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\Auth\AuthUserController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::prefix('auth')
    ->controller(AuthUserController::class)
    ->group(function () {
        Route::post('register', 'register')
            ->middleware('throttle:10,1');

        Route::post('login', 'login')
            ->middleware('throttle:10,1');

        Route::middleware('auth:sanctum')
            ->group(function () {
                Route::get('me', fn (Request $request) => $request->user());

        Route::post('logout', 'logout');
        Route::post('logout-all', 'logoutAll');
    });
});

})->middleware('auth:sanctum');

// User Profile data
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/profile', [ProfileController::class, 'show']);
    Route::post('/profile', [ProfileController::class, 'update']);
});
