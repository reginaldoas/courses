<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Usuario as UsuarioModel;
use App\Http\Controllers\Api\Usuario as UsuarioApi;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

Route::prefix('v1')->group(function(){
    Route::get('lista', function(){
        return UsuarioModel::listar(30);
    });

    Route::post('cadastra', [UsuarioApi::class, 'save']);
    Route::post('edita', [UsuarioApi::class, 'edit']);
});
