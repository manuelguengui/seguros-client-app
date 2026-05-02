<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Controllers\UserController;

class FuncionarioController extends UserController
{
    //
    public function get_funcionarios(Request $req){
        $funcionarios = User::select("id", "nome", "email", "N_Documento", "sexo", "created_at", "updated_at", "created_by", "updated_by")->WhereNotIn("acesso" ,["Aluno","Formador"]);

        if($req->search)
            $funcionarios->where("nome", "like", "%".$req->search."%")->orWhere("N_Documento", "like", "%". $req->search ."%");

        
        $users = $funcionarios->orderBy("created_at", "desc")->paginate(16);

        $parametros = [
            "users"=>$users,
        ];

        return view('funcionario.index', $parametros);
    }
}
