<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\UserController;
use App\Models\Curso;
use App\Http\Controllers\Util\HelperUsers;

class AlunoController extends UserController
{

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
}
