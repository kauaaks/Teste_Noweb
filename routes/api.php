<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PostagemController;
use App\Http\Middleware\AuthenticateApi;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
});

Route::get('/users', [UserController::class, 'index']);
Route::get('/users/{id}', [UserController::class, 'show']);
Route::put('/users/{id}', [UserController::class, 'update']);
Route::delete('/users/{id}', [UserController::class, 'destroy']);

Route::get('/postagens', [PostagemController::class, 'index']);

Route::middleware([AuthenticateApi::class])->group(function () {
    Route::post('/postagens', [PostagemController::class, 'store']);
    Route::put('/postagens/{postagem}', [PostagemController::class, 'update']);
    Route::delete('/postagens/{postagem}', [PostagemController::class, 'destroy']);
});
