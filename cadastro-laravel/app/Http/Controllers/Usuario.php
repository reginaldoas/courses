<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario as UsuarioModel;

class Usuario extends Controller
{
    public function cadastrar()
    {
        return view('usuario.cadastro');
    }

    public function salvar(Request $request)
    {
        $request->validate([
            "nome" => "required",
            "email" => "required|email|unique:system_usuario,email",
            "senha" => "required|min:5"
        ]);

        // dd($request->all()); //imprime a requisicao do form

        if(UsuarioModel::cadastrar($request)){
            return view('usuario.sucesso', [
                "fulano" => $request->input('nome')
            ]);
        }else{
            echo "Ops! Falhou ao cadastrar!";
        }

    }

    public function lista()
    {
        dd(UsuarioModel::listar(30));
    }

}
