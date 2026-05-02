<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Controllers\UserController;

class FormadorController extends UserController
{
    //
    public function get_formadores(Request $req){
        $formadores = User::select("id", "nome", "email", "N_Documento", "sexo", "creartd_at", "updated_at", "created_by", "updated_by")->where("acesso", "Formador");

        if($req->search)
            $formadores->where("nome", "like", "%".$req->search."%")->orWhere("N_Documento", "like", "%". $req->search ."%");


        
        $users = $formadores->orderBy("created_at", "desc")->paginate(16);

        $parametros = [
            "users"=>$users,
        ];

        return view('formador.index', $parametros);
    }
}
