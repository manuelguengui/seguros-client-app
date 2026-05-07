<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\UserController;
use App\Models\Curso;
use App\Http\Controllers\Util\HelperUsers;
use App\Models\Matricula;
use Illuminate\Support\Facades\Auth;

class AlunoController extends UserController
{
    protected $curso;

    public function get_alunos(Request $req)
    {
        $alunos = HelperUsers::GET_ALUNOS($req);
        $cursos = Curso::select("id", "curso")->get();
     
        $paramentros = [
            "users" => $alunos,
            "cursos" => $cursos,
        ];
        
        return view("aluno.index", $paramentros);
    }


    
   /**
    * Matricular aluno.
    *
    * @return O aluno se haver sucesso
    * @return 400 se haver erro
    */
    public function matricular($id, $curso, $periodo) {
        $this->id = $id;
        $this->curso = $curso;
        $this->periodo = $periodo;
        
        $matricula = Matricula::create([
            "user_id"=> $this->id,
            "curso_id"=>  $this->curso,
            "periodo"=>  $this->periodo,
            "created_by"=>  Auth::user()->id,
        ]);

        if($matricula) return $matricula;

        return "400";

    }
}

