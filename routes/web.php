<?php

use App\Http\Controllers\RecuperaSenha;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/recupera-senha', [RecuperaSenha::class, 'recuperaSenha']);
Route::post('/recupera-senha', [RecuperaSenha::class, 'postRecuperaSenha'])->name('recupera-senha');
