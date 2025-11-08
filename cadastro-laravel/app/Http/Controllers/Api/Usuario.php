<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Usuario as UsuarioModel;
use App\Http\Requests\Usuario as UsuarioRequest;
use Carbon\Carbon;
use Hash;

class Usuario extends Controller
{
    public function save(Request $request)
    {
        
        $usuarioValidator = new UsuarioRequest();
        $validator = validator($request->all(), $usuarioValidator->rules(), $usuarioValidator->messages());

        // Verifica se a validação falhou
        if ($validator->fails()) {
            return response()->json([
                'error' => true,
                'message' => 'Falha na solicitação',
                'erros' => $validator->errors()
            ], 409);
        }else{
            if(UsuarioModel::cadastrar($request)){
                $nome = $request->input('nome');
                return response()->json([
                    'error' => false,
                    'message' => "Olá {$nome}. Cadastro realizado com sucesso!"
                ], 200);
            }else{
                return response()->json([
                    'error' => true,
                    'message' => 'Ops! Falhou ao cadastrar!',
                ], 409);
            }
        }

    }

    public function edit(Request $request)
    {
        
        $id = $request->input('id') ? (int)($request->input('id')) : 0;

        if(empty($id)){
            return response()->json([
                'error' => true,
                'message' => 'Ops! Falha na solicitação!',
            ], 409);
        }else{

            $usuarioValidator = new UsuarioRequest();
            $validator = validator($request->all(), $usuarioValidator->rules(), $usuarioValidator->messages());

            // Verifica se a validação falhou
            if ($validator->fails()) {
                return response()->json([
                    'error' => true,
                    'message' => 'Falha na solicitação',
                    'erros' => $validator->errors()
                ], 409);
            }else{
                
                $save = UsuarioModel::find($id);
                if(!$save){
                    return response()->json([
                        'error' => true,
                        'message' => 'Usuário não encontrado!',
                    ], 409);
                }else{

                    $dados = [
                        "nome" => $request->input("nome"),
                        "email" => $request->input("email"),
                        "senha" => Hash::make($request->input('senha')),
                        // "data_updated" => new Carbon()
                    ];
                    
                    if($save->update($dados)){
                        return response()->json([
                            'error' => false,
                            'message' => "Registro atualizado com sucesso!"
                        ], 200);
                    }else{
                        return response()->json([
                            'error' => true,
                            'message' => 'Ops! Falha na solicitação!',
                        ], 409);
                    }

                }
                
            }

        }

    }
}
