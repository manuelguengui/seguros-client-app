<?php

namespace App\Http\Controllers\Util;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class HelperUsers extends Controller
{
    static function GET_ALUNOS(Request $req){
        $alunos = User::rightJoin("matriculas", "users.id", "=", "matriculas.user_id")
            ->join("cursos", "cursos.id", "=", "matriculas.curso_id")
            ->select("users.id as userId", "nome", "sexo", "email", "cursos.id as cursoId", "curso", "matriculas.created_at as criado_em", "matriculas.updated_at as actualizado_em", "matriculas.created_by as actualizado_por", "matriculas.updated_by as criado_por");


        if ($req->search) {
            $alunos->where("nome", "like", "%" . $req->search . "%")
                ->orWhere("N_Documento", "like", "%" . $req->search . "%");
        }

        if ($req->curso) {
            $alunos->where("cursos.id", $req->curso);
        }

        if ($req->sexo) {
            $alunos->where("users.sexo", $req->sexo);
        }

        $alunos = $alunos->orderBy("matriculas.created_at", "desc")->paginate(16);

        return $alunos;
    }
}
