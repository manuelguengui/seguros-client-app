<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Curso;
use Illuminate\Http\Request;
use App\Http\Controllers\Util\HelperUsers;


class DashboardController extends Controller
{

  protected $search;
  protected $curso;

 


  public function index(Request $req)
  {


    if (!Auth::user()) return redirect()->route("login");

    $alunos = HelperUsers::GET_ALUNOS($req);

    $cursos = Curso::withCount('matriculas')->get();

    // separar dados para o gráfico
    $labels = $cursos->pluck('curso'); // nomes dos cursos
    $series = $cursos->pluck('matriculas_count'); // quantidade de alunos


    $parametros = [
      "alunos" => $alunos,
      "labels" => $labels,
      "series" => $series,
      "cursos" => $cursos,
    ];

    return view("Dashboard", $parametros);
  }
}
