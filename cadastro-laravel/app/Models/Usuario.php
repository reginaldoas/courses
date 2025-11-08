<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Hash;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class Usuario extends Model
{
    /**
     * The database connection that should be used by the model.
     *
     * @var string
     */
    protected $connection = 'sqlite';

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'system_usuario';

    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'id';

    /**
     * Indicates if the model's ID is auto-incrementing.
     *
     * @var bool
     */
    public $incrementing = true;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nome',
        'email',
        'senha',
        'data_created',
        'data_updated'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'senha',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        // Se a sua coluna de senha for hash, não precisa de cast especial, mas o Laravel espera que ela seja um hash
    ];

    /**
     * O nome da coluna que armazena a data de criação.
     * 
     * @var string
     */
    const CREATED_AT = 'data_created'; // Definimos como null para ignorar created_at

    /**
     * O nome da coluna que armazena a data da última atualização.
     *
     * @var string
     */
    const UPDATED_AT = 'data_updated'; // Aponta para a sua coluna personalizada

    public static function listar(int $limite)
    {
        $sql = self::select([
            "id",
            "nome",
            "email",
            "senha",
            "data_created",
            "data_updated"
        ])
        ->limit($limite);

        return $sql->get();

        // dd($sql->toSql()); print query
    }

    public static function cadastrar(Request $request)
    {   
        DB::enableQueryLog(); //o insert nao tem o query builder entao se utiliza o query log para pegar a query de insercao

        return self::insert([
            "nome" => $request->input('nome'),
            "email" => $request->input('email'),
            "senha" => Hash::make($request->input('senha')),
            // "data_created" => DB::raw('NOW()') //nao funciona para sqllite
            // "data_created" => new Carbon()
        ]);

        // dd(DB::getQueryLog(), $request->all());
    }

}
