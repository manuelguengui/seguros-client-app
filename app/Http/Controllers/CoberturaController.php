<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cobertura;
use Illuminate\Support\Facades\Auth;
use Exception;

use App\Http\Requests\Cobertura\CoberturaRequest;
use DateTime;

class CoberturaController extends Controller
{

    protected   $descricao;
    protected   $cobertura;
    protected   $valor = 3000;

    public function index(Request $req)
    {
        $coberturas = Cobertura::select("coberturas.id", "cobertura", "valor", "coberturas.created_at", "coberturas.updated_at", "uc.nome as created_by", "uu.nome as updated_by")
            ->leftJoin("users as uc", "uc.id", "=", "coberturas.id")
            ->leftJoin("users as uu", "uu.id", "=", "coberturas.id");

        if ($req->search)
            $coberturas->where("cobertura", "like", "%$req->search%");

        $coberturas = $coberturas->orderBy("created_at", "desc")->paginate(10);

        $dados = [
            "coberturas" => $coberturas,
        ];

        return view("coberturas.index", $dados);
    }

    // retornar formulário para editar o cobertura
    public function cadastro(Cobertura $cobertura)
    {
        return view('coberturas.cadastrar');
    }


    public function cadastrar(CoberturaRequest $req)
    {

        try {
            $this->valor = $req->valor;
            $this->cobertura = $req->cobertura;
            $this->descricao = $req->descricao;


            $cobertura = Cobertura::create([
                "cobertura" => $this->cobertura,
                "valor" => $this->valor,
                "descricao" => $this->descricao,
                "created_by" => Auth::user()->id ?? null,
            ]);


            if ($cobertura) return redirect()->route('coberturas')->with("success", "O cobertura $this->cobertura foi cadastrado com sucesso");

            return redirect()->back()->withErrors(["error" => "Não foi possível cadastrar o cobertura $this->cobertura."]);
        } catch (Exception $th) {
            return redirect()->back()->withErrors(["error" => "Algo ocorreu mail, tenta novamente."]);
        }
    }



    public function apagar(Cobertura $cobertura)
    {

        try {
            $cobertura->update([
                "deleted_by" => Auth::user()->id ?? null,
            ]);

            if ($cobertura->delete())
                return redirect()->back()->with("success", "cobertura eliminado com sucesso");

            return redirect()->back()->withErrors(["error" => "Não foi possível eliminar o cobertura."]);
        } catch (Exception $th) {
            return redirect()->back()->withErrors(["error" => "Algo ocorreu mal, tente novamente."]);
        }
    }

    public function editar(Cobertura $cobertura)
    {
        $dados = [
            "cobertura" => $cobertura,
        ];
        return view('coberturas.cadastrar', $dados);
    }

    public function actualizar(Request $req, Cobertura $cobertura)
    {
        try {
            $this->valor = $req->valor;
            $this->cobertura = $req->cobertura;
            $this->descricao = $req->descricao;

            $cobertura = $cobertura->update([
                "cobertura" => $this->cobertura,
                "valor" => $this->valor,
                "descricao" => $this->descricao,
                "updated_by" => Auth::user()->id ?? null,
            ]);


            if ($cobertura) return redirect()->route('coberturas')->with("success", "cobertura atualizado com sucesso");

            return redirect()->back()->withErrors(["error" => "Não foi possível atualizar o cobertura."]);
        } catch (Exception $th) {
            return redirect()->back()->withErrors(["error" => "Algo ocorreu mal, tente novamente."]);
        }
    }
}
