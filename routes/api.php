<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CompanyController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\AuthController;

// Public Routes
Route::post('/login', [AuthController::class, 'login'])->name('login');
// Guarded Routes
Route::middleware('auth:sanctum')->group(function (){
    // Authentication routes
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', function (Request $request){
        return $request->user();
    });
    // Resource routes
    Route::apiResource('companies', CompanyController::class );
    Route::apiResource('users', UserController::class );
    
});
