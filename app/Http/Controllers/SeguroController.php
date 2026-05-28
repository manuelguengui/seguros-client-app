<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Agendamento;
use App\Models\Sinistro;
use App\Models\Pagamento_seguro;
use Exception;

class SeguroController extends Controller
{
    public function index()
    {
        if (!session()->has("empresa")) {
            return redirect()->route("home")->withErrors(["sessao" => "Faça login para aceder a esta página."]);
        }


        $agendamentos = Agendamento::select("data", "id")->where("status", 1)->orderBy("created_at", "desc")->get();

        $minha_agendas = Agendamento::select("data", "id", "cliente_nome", "status")->where("status", 2)->where("empresa_id", session("empresa")->id)->orderBy("created_at", "desc")->get();

        $id = Pagamento_seguro::where("empresa_id", session("empresa")->id)->max("id");
        $pagamento = Pagamento_seguro::where(["empresa_id"=> session("empresa")->id, "id"=> $id])->first();

// dd($pagamento);


        $dados = [
            "agendamentos" => $agendamentos,
            "pagamento" => $pagamento,
            "minha_agendas" => $minha_agendas,
        ];
        return view('seguro.index', $dados);
    }


    public function agendar(Request $req)
    {

        $req->validate([
            "agendamento" => ["required"],
            "nome" => ["required"],
        ],
        [
            "agendamento.required" =>"Selecione uma data",
            "nome.required" =>"Preenche o seu nome",
        ]);


        try {

            $agendamento = Agendamento::where("id", $req->agendamento)
                ->update([
                    "cliente_nome" => $req->nome,
                    "empresa_id" => (session("empresa")->id),
                    "status" => 2
                ]);

            if ($agendamento)
                return back()->with("success", "Agendamento marcado");

            return back()->withErrors(["error" => "Não foi possível marca esta data"]);
        } catch (Exception $th) {
            dd($th);
            return back()->withErrors(["error" => "Algo ocorreu mal, tenta novamente mais tarde"]);
        }
    }
}
