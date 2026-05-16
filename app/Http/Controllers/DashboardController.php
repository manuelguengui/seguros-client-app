<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Sinistro;
use App\Models\Empresa;
use Illuminate\Http\Request;
use App\Http\Controllers\Util\HelperUsers;



class DashboardController extends Controller
{
  public function dashboard()
  {

  
    /*
    |--------------------------------------------------------------------------
    | MESES
    |--------------------------------------------------------------------------
    */

    $meses = config('Util.MANTH');
// dd($meses);
    /*
    |--------------------------------------------------------------------------
    | EMPRESAS COM SINISTROS
    |--------------------------------------------------------------------------
    */

    $empresas = Empresa::with('sinistros')->get();

    $series = [];

    foreach ($empresas as $empresa) {

      $dados = [];

      foreach ($meses as $numeroMes => $nomeMes) {

        $total = $empresa->sinistros
          ->filter(function ($sinistro) use ($numeroMes) {

            return $sinistro->created_at->month == $numeroMes;
          })
          ->count();

        $dados[] = $total;
      }

      $series[] = [
        'name' => $empresa->empresa,
        'data' => $dados
      ];
    }

    /*
    |--------------------------------------------------------------------------
    | GRÁFICO PIZZA
    |--------------------------------------------------------------------------
    */

    $activos = Sinistro::where('status', true)->count();

    $inactivos = Sinistro::where('status', false)->count();

    return view('dashboard', compact(
      'series',
      'meses',
      'activos',
      'inactivos'
    ));

  }
}
