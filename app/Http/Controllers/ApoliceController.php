<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Apolice_cobertura;
use App\Models\Empresa_equipamento;
use App\Models\Apolice;


class ApoliceController extends Controller
{
    public function index()
    {
        if (!session()->has("empresa")) {
            return redirect()->route("home")->withErrors(["sessao" => "Faça login para aceder a esta página."]);
        }


        $coberturas = Apolice_cobertura::select("cobertura")
            ->where("apolice_coberturas.id", session("empresa")->id)->join("coberturas", "coberturas.id", "=", "apolice_coberturas.cobertura_id")->get();


        $apolice = Apolice::select("valor", "forma_pagamento", "status")->where("numero", session("empresa")->apolice_id)->first();



        $equipamento = Empresa_equipamento::select("edificio", "equipamento", "mercadoria")->where("empresa_id", (session("empresa")->id))->first();

        $dados = [
            "coberturas" => $coberturas,
            "equipamento" => $equipamento,
            "apolice" => $apolice,
        ];

        return view("apolice.index", $dados);
    }


    public function imprimir()
    {
        if (!session("empresa")) return back();

    $apolice = Apolice::where("numero", session("empresa")->apolice_id)->first();

        $dados = [
            "empresa" => session("empresa"),
            "apolice" => $apolice,
        ];
        return view("apolice.pdf", $dados);
    }
}
