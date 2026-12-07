<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::middleware('throttle:10,1')->group(function(){
    Route::post('/register',[AuthController::class,'register']);
    Route::post('/login',[AuthController::class,'login']);
});

Route::middleware(['auth:sanctum'])->group(function(){
    Route::get('/me',[AuthController::class,'me']);
    Route::post('/logout',[AuthController::class,'logout']);
});

Route::middleware('doctor')->group(function(){
    Route::get('/test',fn()=>response()->json(['ok'=>true, 'msg'=>'Bienvenido doctor']));
});