<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Apolice_cobertura;
use App\Models\Equipamento_empresas;
use App\Models\Apolice;


class ApoliceController extends Controller
{
    public function index(){
        if(!session()->has("empresa")){
            return redirect()->route("home")->withErrors(["sessao" => "Faça login para aceder a esta página."]);
        }


        $coberturas = Apolice_cobertura::select("cobertura")
        ->where("apolice_coberturas.id", session("empresa")->id)->join("coberturas", "coberturas.id", "=","apolice_coberturas.cobertura_id")->get();


        $apolice = Apolice::select("valor", "forma_pagamento", "status")->where("numero", session("empresa")->apolice_id)->first();



        $equipamentos = Equipamento_empresas::where("empresa_id", (session("empresa")->id))->first();

        $dados = [
            "coberturas"=>$coberturas,
            "equipamentos"=>$equipamentos,
            "apolice"=>$apolice,
        ];

        return view("apolice.index", $dados);
    }
}
