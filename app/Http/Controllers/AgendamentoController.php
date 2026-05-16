<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Agendamento;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;
use Exception;



class AgendamentoController extends Controller
{
    public function index(Request $req)
    {
        $agendamentos = Agendamento::select("agendamentos.id", "empresa", "agendamentos.data", "agendamentos.status", "agendamentos.created_at", "agendamentos.updated_at")
            ->leftJoin("empresas", "empresas.id", "agendamentos.empresa_id")
            ->where("agendamentos.created_by", Auth::user()->id ?? "");

        if ($req->search)
            $agendamentos->where("empresa", "LIKE", "%$req->search%")->orWhere("nif", "LIKE", "%$req->search%");

        if ($req->status)
            $agendamentos->where("status", $req->status);

        $agendamentos = $agendamentos->orderBy("agendamentos.created_at", "DESC")->paginate(10)->withQueryString();

        $dados = [
            "agendamentos" => $agendamentos,

        ];


        return view("agendamento.index", $dados);
    }

    public function cadastrar(Request $request)
    {
        try {
            request()->validate(
                [

                    "agendamento" => "required|date",
                ],
                [
                    "agendamento.required" => "A data do agendamento é obrigatória",
                    "agendamento.date" => "A data do agendamento deve ser uma data válida",
                ]
            );

            $agendamento = Agendamento::create([
                "empresa_id" => $request->empresa,
                "data" => $request->agendamento,
                "created_by" => Auth::user()->id ?? null,
            ]);

            if ($agendamento)
                return redirect()->route("agendamentos")->with("success", "Agendamento criado com sucesso");
            else
                return redirect()->back()->withErrors("error", "Ocorreu um erro ao criar o agendamento");
        } catch (Exception $th) {
            return redirect()->back()->withErrors("error", "Algo ocorreu mal, tente novamente mais tarde");
        }
    }

    public function apagar(Agendamento $agendamento)
    {
        try {
            if ($agendamento->delete())
                return back()->with("success", "Agendamento apagado com sucesso");
            else
                return back()->withErrors("error", "Ocorreu um erro ao apagar o agendamento");
        } catch (Exception $th) {
            return back()->withErrors("error", "Algo ocorreu mal, tente novamente");
        }
    }

    public function editar(Request $req, Agendamento $agendamento)

    {
        $agendamentos = Agendamento::select("agendamentos.id", "empresa", "agendamentos.data", "agendamentos.status", "agendamentos.created_at", "agendamentos.updated_at")
            ->join("empresas", "empresas.id", "agendamentos.empresa_id")
            ->where("agendamentos.created_by", Auth::user()->id ?? "");

        if ($req->search)
            $agendamentos->where("empresa", "LIKE", "%$req->search%")->orWhere("nif", "LIKE", "%$req->search%");

        if ($req->status)
            $agendamentos->where("status", $req->status);

        $agendamentos = $agendamentos->orderBy("agendamentos.created_at", "DESC")->paginate(10)->withQueryString();

        $dados = [
            "agendamentos" => $agendamentos,
            "agendamento" => $agendamento,
            "agendamento_data" => Carbon::parse($agendamento->data)->format('Y-m-d\TH:i')
        ];
        return view("agendamento.index", $dados);
    }

    public function actualizar(Request $req, Agendamento $agendamento)
    {
        try {
            request()->validate([
                "agendamento" => "required|date",
            ]);

            $agendamento->update([
                "data" => $req->agendamento,
                "updated_by" => Auth::user()->id ?? null,
            ]);

            if ($agendamento)
                return redirect()->route("agendamentos")->with("success", "Agendamento actualizado com sucesso");
            else
                return redirect()->back()->withErrors("error", "Ocorreu um erro ao actualizar o agendamento");
        } catch (Exception $th) {
            return redirect()->back()->withErrors("error", "Algo ocorreu mal, tente novamente");
        }
    }
}
