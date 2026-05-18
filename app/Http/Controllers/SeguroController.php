<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Agendamento;
use App\Models\Sinistro;
use App\Models\Empresa;
use Exception;

class SeguroController extends Controller
{
    public function index()
    {
        if (!session()->has("empresa")) {
            return redirect()->route("home")->withErrors(["sessao" => "Faça login para aceder a esta página."]);
        }


        $agendamentos = Agendamento::select("data", "id")->where("status", false)->orderBy("created_at", "desc")->get();

       $pagamentos = Empresa::join("pagamento_seguros as pagamentos", "empresas.id", "=", "pagamentos.empresa_id")->where("empresas.id", session("empresa")->id)
                ->join("seguros", "seguros.id", "=", "pagamentos.seguro_id")
                ->whereIn('pagamentos.id', function ($query) {
                    $query->selectRaw('MAX(id)')
                        ->from('pagamento_seguros')
                        ->groupBy('empresa_id'); // Removida a vírgula extra aqui
                })
                // Correção dos Joins: "tabela as alias"
                ->leftJoin("users as uc", "uc.id", "=", "pagamentos.created_by")
                ->leftJoin("users as uu", "uu.id", "=", "pagamentos.updated_by")
                ->select(
                    "seguros.seguro",
                    "pagamentos.inicio_data_seguro", // Boa prática: especificar a tabela
                    "pagamentos.fim_data_seguro",   // Boa prática: especificar a tabela
                    "pagamentos.id as pagamento_id",
                    "pagamentos.created_at",
                    "pagamentos.updated_at",
                    // Correção da seleção: selecionando a coluna correta (ex: name) usando o alias da tabela
                    "uc.nome as created_by",
                    "uu.nome as updated_by"
                );

                // dd($pagamento);


        $dados = [
            "agendamentos" => $agendamentos,
            "pagamentos" => $pagamentos,
        ];
        return view('seguro.index', $dados);
    }


    public function agendar(Request $req)
    {

        $req->validate([
            "agendamento" => ["required"],
            "nome" => ["required"],
        ]);


        try {

            $agendamento = Agendamento::where("id", $req->agendamento)
            ->update([
                "cliente_nome"=>$req->nome,
                "empresa_id"=>(session("empresa")->id),
                "status"=>true
            ]);

            if($agendamento)
                return back()->with("success", "Agendamento marcado");

            return back()->withErrors(["error"=>"Não foi possível marca esta data"]);



        } catch (Exception $th) {
            dd($th);
            return back()->withErrors(["error"=>"Algo ocorreu mal, tenta novamente mais tarde"]);
            
        }
    }
}
