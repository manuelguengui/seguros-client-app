<?php

namespace App\Http\Controllers;

use App\Models\Sinistro;
use Illuminate\Http\Request;

class SinistroController extends Controller
{
    public function index(Request $req){

        $sinistros = Sinistro::join("empresas","empresa_id", "empresas.id")
        
        ->select(
            "empresa",
            "nif",
            "sinistro",
            "data",
            "status",
            "sinistros.id",
            "sinistros.created_at",
            "sinistros.updated_at",
        );

        if($req->search)
            $sinistros->where("empresa", "like", "%$req->search%")->orWhere("nif", "like", "%$req->search%")->orWhere("sinistro", "like", "%$req->search%");

        $sinistros = $sinistros->orderBy("sinistros.created_at", "desc")->paginate(10);

        

        $dados=[
            "sinistros"=>$sinistros,
        ];


        return view('sinistro.index', $dados);
    }
}
