<?php

use App\Http\Controllers\PostagemWebController;
use App\Http\Controllers\AuthController;

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'loginWeb']);

Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'registerWeb']);

Route::post('/logout', [AuthController::class, 'logoutWeb'])->name('logout');


Route::get('/postagens', [PostagemWebController::class, 'index'])->name('postagens.index');

Route::middleware(['auth'])->group(function() {
    Route::get('/postagens/create', [PostagemWebController::class, 'create'])->name('postagens.create');
    Route::post('/postagens', [PostagemWebController::class, 'store'])->name('postagens.store');
    Route::get('/postagens/{id}/edit', [PostagemWebController::class, 'edit'])->name('postagens.edit');
    Route::put('/postagens/{id}', [PostagemWebController::class, 'update'])->name('postagens.update');
    Route::delete('/postagens/{id}', [PostagemWebController::class, 'destroy'])->name('postagens.destroy');
});

Route::get('/postagens/{id}', [PostagemWebController::class, 'show'])->name('postagens.show');