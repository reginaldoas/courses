<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Usuario;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', [Usuario::class, 'cadastrar'])->name('home');
Route::get('/lista', [Usuario::class, 'lista'])->name('lista');
Route::post('/salvar', [Usuario::class, 'salvar'])->name('salvar');
