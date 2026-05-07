<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Controllers\UserController;
use App\Models\Formador_Curso;
use Illuminate\Support\Facades\Auth;

class FormadorController extends UserController
{
    //
    public function get_formadores(Request $req){
        $formadores = User::select("id", "nome", "email", "n_doc", "sexo", "creartd_at", "updated_at", "created_by", "updated_by")->where("user", "Formador");

        if($req->search)
            $formadores->where("nome", "like", "%".$req->search."%")->orWhere("n_doc", "like", "%". $req->search ."%");


        
        $users = $formadores->orderBy("created_at", "desc")->paginate(16);

        $parametros = [
            "users"=>$users,
        ];

        return view('formador.index', $parametros);
    }


        
   /**
    * Matricular aluno.
    *
    * @return Os dados do formador relacionado ao curso se haver sucesso
    * @return 400 se haver erro
    */
    public function cadastrar($id,  $curso, $periodo){
         $this->id = $id;
        $this->curso = $curso;
        $this->periodo = $periodo;
        
        $fromador_curso = Formador_Curso::create([
            "user_id"=> $this->id,
            "curso_id"=>  $this->curso,
            "periodo"=>  $this->periodo,
            "created_by"=>  Auth::user()->id,
        ]);


        if($fromador_curso) return $fromador_curso;

        return "400";
    }
}
