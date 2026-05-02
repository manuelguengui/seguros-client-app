<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tarefa;
use App\Http\Requests\tarefa\TarefaRequest;
use Illuminate\Support\Facades\Auth;

class TarefaController extends Controller
{
    //

    public function index(Request $req)
    {
        // if (Auth()->user())

        $tarefas = Tarefa::leftJoin("users", "tarefas.created_by", "users.id")
            ->select("nome", "tarefa", "cliente", "cliente_tel", "tarefas.id as tarefa_id", "tarefas.created_at as criado_em", "tarefas.updated_at as actualizado_em", "tarefas.updated_by as actualizado_po", "status", "tarefas.data_entrega");

        if ($req->search)
            $tarefas->where("tarefas.cliente", "like", "%" . $req->search . "%")
                ->orWhere("tarefas.cliente_tel", "like", "%" . $req->search . "%");

        $tarefas = $tarefas->orderBy("tarefas.created_at", "desc")->paginate(15);


        $parametros = [
            "tarefas" => $tarefas,
        ];


        return view("tarefa.index", $parametros);
    }




    public function create()
    {
        return view("tarefa.create");
    }




    public function store(TarefaRequest $req)
    {
        $req->validated();

        $tarefa = Tarefa::create(
            [
                "tarefa"=>$req->tarefa,
                "cliente"=>$req->cliente,
                "cliente_tel"=>$req->telefone,
                "data_entrega"=>$req->data_entrega,
                "descricao"=>$req->descricao,
                "created_by"=> Auth::user()->id,
            ]
        );

        if($tarefa) return redirect()->back()->with("success", "Tarefa realizada com sucesso");

        return redirect()->back()->withErrors("error", "Ups :( algo ocorreu mal <br> Tenta novamente mais tarde");
    }
}
