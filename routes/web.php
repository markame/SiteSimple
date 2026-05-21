<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostagemController;


Route::get('/',[PostagemController::class,'index'])->name('index');
Route::get('/postagens/create', [PostagemController::class, 'create'])
    ->name('postagens.create');

Route::post('/postagens', [PostagemController::class, 'store'])
    ->name('postagens.store');
Route::get('/postagens/create', [PostagemController::class, 'create'])
    ->name('postagens.create');

Route::post('/postagens', [PostagemController::class, 'store'])
    ->name('postagens.store');

Route::put('/postagens/{postagem}', [PostagemController::class, 'update'])
    ->name('postagens.update');

Route::delete('/postagens/{postagem}', [PostagemController::class, 'destroy'])
    ->name('postagens.destroy');
