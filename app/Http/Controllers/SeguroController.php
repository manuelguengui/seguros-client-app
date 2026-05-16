<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Seguro;
use App\Http\Requests\seguro\SeguroRequest;
use Exception;
use Illuminate\Support\Facades\Auth;



class SeguroController extends Controller
{

    protected   $descricao;
    protected   $seguro;
    protected   $valor = 3000;

    public function index(Request $req)
    {
        $seguros = Seguro::select("seguros.id", "seguro", "valor", "seguros.created_at", "seguros.updated_at", "uc.nome as created_by", "uu.nome as updated_by")
            ->leftJoin("users as uc", "uc.id", "=", "seguros.created_by")
            ->leftJoin("users as uu", "uu.id", "=", "seguros.updated_by");

        if ($req->search)
            $seguros->where("seguro", "like", "%$req->search%");

        $seguros = $seguros->orderBy("created_at", "desc")->paginate(10);

        $dados = [
            "seguros" => $seguros,
        ];

        return view("seguros.index", $dados);
    }

    // retornar formulário para editar o seguro
    public function cadastro(Seguro $seguro)
    {

        return view('seguros.cadastrar');
    }


    public function cadastrar(SeguroRequest $req)
    {
        try {
            $this->valor = $req->valor;
            $this->seguro = $req->seguro;
            $this->descricao = $req->descricao;


            $seguro = Seguro::create([
                "seguro" => $this->seguro,
                "valor" => $this->valor,
                "descricao" => $this->descricao,
                "created_by" => Auth::user()->id ?? null,
            ]);


            if ($seguro) return redirect()->route('seguro')->with("success", "O seguro $this->seguro foi cadastrado com sucesso");

            return redirect()->back()->withErrors(["error" => "Não foi possível cadastrar o seguro $this->seguro."]);
        } catch (Exception $th) {
            return redirect()->back()->withErrors(["error" => "Algo ocorreu mal, tente novamente"]);
        }
    }



    public function apagar(Seguro $seguro)
    {
        try {
            $seguro->update([
                "deleted_by" => Auth::user()->id ?? null,
            ]);
            if ($seguro->delete()) return redirect()->back()->with("success", "Seguro eliminado com sucesso");

            return redirect()->back()->withErrors(["error" => "Não foi possível eliminar o seguro."]);
        } catch (Exception $th) {
            return redirect()->back()->withErrors(["error" => "Algo ocorreu mal, tenta novemente."]);
        }
    }

    public function editar(Seguro $seguro)
    {
        $dados = [
            "seguro" => $seguro,
        ];
        return view('seguros.cadastrar', $dados);
    }

    public function actualizar(Request $req, Seguro $seguro)
    {
        try {
            $this->valor = $req->valor;
            $this->seguro = $req->seguro;
            $this->descricao = $req->descricao;

            $seguro = $seguro->update([
                "seguro" => $this->seguro,
                "valor" => $this->valor,
                "descricao" => $this->descricao,
                "updated_by" => Auth::user()->id ?? null,
            ]);


            if ($seguro) return redirect()->route('seguro')->with("success", "Seguro atualizado com sucesso");

            return redirect()->back()->withErrors(["error" => "Não foi possível atualizar o seguro."]);
        } catch (Exception $th) {
            return redirect()->back()->withErrors(["error" => "algo ocoreu mal, tenta novamente"]);
        }
    }
}
