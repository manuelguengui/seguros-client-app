<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\UserController;
use App\Http\Requests\Validar_cadastro_user;
use App\Models\Aluno;
use App\Models\Curso;
use App\Models\Periodo;
use App\Models\User;
use Illuminate\Support\Facades\Auth;


    

class AlunoController extends UserController
{
    protected $cursos = [];

    

    public function get_alunos(){
        // $aluno = User::with("cursos")->get();
        return view("autenticado.aluno.alunos", ["alunos"=>$aluno]);
    }





    public function index()
    {

        // dd(encrypt(1, true));
        dd(decrypt("eyJpdiI6ImtVdGNjQmVHdEVYbXlObXJyN2tTQ1E9PSIsInZhbHVlIjoiMGFXWk81bHE5cTBhalF1QklJU1hQZz09IiwibWFjIjoiMjM0YTg0NzA2YjFjM2E4NzE5ZjExYzhhZjUxNGIzYzUwYmRkZGFjZGNjZTZm ", true));

        // $cursos = Curso::select("id", "curso")->orderBy("curso", "ASC")->get();
        // $periodos = Periodo::select("id", "periodo")->get();
        // $parametros = [
        //     "cursos" => $cursos,
        //     "periodos" => $periodos
        // ];
        return view("autenticado.aluno.cadastro_alunos");
    }

    public function cadastrar_aluno(Validar_cadastro_user $request)
    {
        $request->validated();
        $user = $this->cadastrar_user($request);


        
      

        if($user == "400"){
            return back()->withErrors(
                ["documento_de_identidade"=> "Já existe um usuário com este documento de identidade, mas com um email diferente","email"=>"Email de usuário diferente"]
               );

        }else if($user == "401"){
            return back()->withErrors(["email"=>"Já existe um usuário com este email"]);
        }

        $aluno = Aluno::create([
            "usuario_id" => $user->id,
            "curso_id" => $request->curso,
            "periodo_id" => $request->periodo,
             "created_by" => Auth::id() ?? null,
        ]);

        return back();
    }

    // public function get_curso_periodo($id = null){

    // $periodos = Curso::find($id)->get_curso_periodo()->select("id", "periodo")->orderBy("periodo", "ASC")->get();
    //     return response()->json($periodos);
    // }
}
