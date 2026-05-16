<?php

namespace App\Http\Controllers;

use App\Models\Empresa;
use Illuminate\Http\Request;
use App\Models\Seguro;
use Illuminate\Support\Carbon;
use App\Models\Pagamento_seguro;
use App\Http\Requests\pagamento\PagamentoRequest;
use Illuminate\Support\Facades\Auth;
use Exception;


class PagamentoSeguroController extends Controller
{
    public function index(Request $req)
    {
        try {
            // $seguros = Empresa::join("pagamentos_seguro as pagamentos", "empresas.id", "pagamentos.empresa_id")
            // ->join("meses", "meses.id", "pagamentos.mes_id")
            // ->join("seguros", "seguros.id", "pagamentos.seguro_id")
            // ->select("empresa", "nif", "mes", "seguro", "pagamentos.created_at", "pagamentos.updated_at", "pagamentos.created_by", "pagamentos.created_by")
            // ->latest()->paginate(10);



            // $seguros = Empresa::Join("pagamento_seguros as pagamentos", "empresas.id", "=", "pagamentos.empresa_id")
            //     ->join("seguros", "seguros.id", "=", "pagamentos.seguro_id")

            //     ->whereIn('pagamentos.id', function ($query) {
            //         $query->selectRaw('MAX(id)')
            //             ->from('pagamento_seguros')
            //             ->groupBy('empresa_id',);
            //     })
            //     ->join("users", "users.id as uc", "pagamentos.created_by")
            //     ->join("users", "users.id as uu", "pagamentos.updated_by")
            //     ->select(
            //         "empresas.id as empresa_id",
            //         "empresas.empresa",
            //         "empresas.nif",
            //         "seguros.seguro",
            //         "seguros.id as seguro_id",
            //         "inicio_data_seguro",
            //         "fim_data_seguro",

            //         "pagamentos.id as pagamento_id",
            //         "pagamentos.created_at",
            //         "pagamentos.updated_at",
            //         "users.uc",
            //         "users.uu"
            //     )
            //     ->orderBy("pagamentos.created_at", "desc")
            //     ->paginate(10);


            $seguros = Empresa::join("pagamento_seguros as pagamentos", "empresas.id", "=", "pagamentos.empresa_id")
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
                    "empresas.id as empresa_id",
                    "empresas.empresa",
                    "empresas.nif",
                    "seguros.seguro",
                    "seguros.id as seguro_id",
                    "pagamentos.inicio_data_seguro", // Boa prática: especificar a tabela
                    "pagamentos.fim_data_seguro",   // Boa prática: especificar a tabela
                    "pagamentos.id as pagamento_id",
                    "pagamentos.created_at",
                    "pagamentos.updated_at",
                    // Correção da seleção: selecionando a coluna correta (ex: name) usando o alias da tabela
                    "uc.nome as created_by",
                    "uu.nome as updated_by"
                );

            if ($req->search) {
                $seguros->where("empresa", "like", "%$req->search%")
                    ->orWhere("nif", "like", "%$req->search%");
            }

            $seguros = $seguros->orderBy("pagamentos.created_at", "desc")
                ->paginate(10);

            $dados = [
                "seguros" => $seguros,
            ];

            return view("pagamentos.index", $dados);
        } catch (Exception $th) {
            return redirect()->route('pagamentos')->withErrors(["error" => "Algo ocorreu mal, tente novamente"]);
        }
    }



    public function cadastro(Empresa $empresa, Seguro $seguro, Pagamento_seguro $pagamento)
    {


        $dados = [
            "empresa" => $empresa,
            "seguro" => $seguro,
            "pagamento" => Carbon::parse($pagamento->fim_data_seguro)->format('Y-m-d\TH:i'),
            "actualizar" => true,
        ];


        return view("pagamentos.cadastrar", $dados);
    }


    public function cadastrar(PagamentoRequest $req, Seguro $seguro, Empresa $empresa)
    {

        try {
            $pagamento = Pagamento_seguro::create([
                "seguro_id" => $seguro->id,
                "empresa_id" => $empresa->id,
                "inicio_data_seguro" => $req->data_inicio,
                "fim_data_seguro" => $req->data_fim,
                "created_by" => Auth::user()->id ?? null,

            ]);

            if ($pagamento)
                return redirect()->route('pagamentos')->with("success", "O seguro da empresa $empresa->empresa foi atualizada com sucesso");

            return redirect()->back()->withErrors(["error" => "Não foi possível atualizar o seguro da empresa $empresa->empresa."]);
        } catch (Exception $th) {
            return redirect()->back()->withErrors(["error" => "Algo ocorreu mal, tenta novamente"]);
        }
    }



    public function apagar(Pagamento_seguro $pagamento)
    {
        try {
            $pagamento->update([
                "deleted_by" => Auth::user()->id ?? null,
            ]);
            if ($pagamento->delete())
                return redirect()->back()->with("success", "Pagamento eliminado com sucesso");

            return redirect()->back()->withErrors(["error" => "Não foi possível eliminar o pagamento"]);
        } catch (Exception $th) {
            return redirect()->back()->withErrors(["error" => "algo ocorreu mal, tente novamente"]);
        }
    }


    public function editar(Empresa $empresa, Seguro $seguro, Pagamento_seguro $pagamento)
    {


        $dados = [
            "empresa" => $empresa,
            "seguro" => $seguro,
            "pagamento_id" => $pagamento->id,
            "pagamento" => Carbon::parse($pagamento->inicio_data_seguro)->format('Y-m-d\TH:i'),
            "pagamento_fim" => Carbon::parse($pagamento->fim_data_seguro)->format('Y-m-d\TH:i'),
            "editar" => true,
        ];


        return view("pagamentos.cadastrar", $dados);
    }


    public function actualizar(PagamentoRequest $req, Pagamento_seguro $pagamento)
    {
        try {
            $empresa = Empresa::find($req->empresa);

            $pagamento = $pagamento->update([
                "inicio_data_seguro" => $req->data_inicio,
                "fim_data_seguro" => $req->data_fim,
                "updated_by" => Auth::user()->id,
            ]);


            if ($pagamento)
                return redirect()->route('pagamentos')->with("success", "O seguro da empresa foi atualizada com sucesso");

            return redirect()->back()->withErrors(["error" => "Não foi possível atualizar o seguro da empresa"]);
        } catch (\Throwable $th) {
            return redirect()->back()->withErrors(["error" => "algo ocorreu mal, tenta novamente"]);
        }
    }
}
