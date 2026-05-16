<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Util\cadastrarController;
use Illuminate\Http\Request;
use App\Models\Empresa;
use App\Models\Apolice;
use App\Http\Requests\empresa\EmpresaRequest;
use App\Models\Pagamento_seguro;
use App\Models\Cobertura;
use App\Models\Seguro;
use App\Models\Apolice_cobertura;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\empresa\EmpresaMail;
use Exception;





class EmpresasController extends Controller
{

    protected $nome;
    protected $nif;
    protected $email;
    protected $telefone;
    protected $logotipo;
    protected $apolice;
    protected $password;
    protected $endereco;
    protected $valor;
    protected $finished_at;
    protected $seguro;

    public function index(Request $req)
    {
        $empresa = Empresa::select("empresas.id", "empresa", "apolice_id", "nif", "empresas.telefone", "empresas.email", "empresas.created_at", "empresas.updated_at", "uc.nome as created_by", "uu.nome as updated_by")
            ->leftJoin("users as uc", "uc.id", "=", "empresas.created_by")
            ->leftJoin("users as uu", "uu.id", "=", "empresas.updated_by");

        if ($req->search)
            $empresa->where("empresa", "like", "%$req->search%")->orWhere("nif", "like", "%$req->search%");


        $empresa = $empresa->paginate(10);

        $dados = [
            "empresas" => $empresa,
        ];
        return view("empresas.index", $dados);
    }



    public function cadastro()
    {
        $coberturas = Cobertura::select("id", "cobertura", "valor", "descricao")->get();
        $seguros = Seguro::select("id", "seguro", "valor")->get();

        $dados = [
            "coberturas" => $coberturas,
            "seguros" => $seguros,
        ];

        return view("empresas.cadastar", $dados);
    }


    public function cadastrar(EmpresaRequest $req)
    {


        try {

            $this->nome = $req->nome;
            $this->nif = $req->nif;
            $this->email = $req->email;
            $this->telefone = $req->telefone;
            $this->valor = $req->valor;
            $this->finished_at = $req->finished_at;
            $this->endereco = $req->endereco;
            $this->logotipo = $req->logotipo;
            $this->apolice = time();
            $this->password = cadastrarController::gerar_password();
            $this->seguro = $req->seguro;



            $apolice = Apolice::create([
                "numero" => $this->apolice,
                "valor" => $this->valor ?? null,
                "status" => $this->status ?? false,
                "created_by" => Auth::user()->id ?? null,
            ]);


            if ($apolice) {
                $empresa = Empresa::create([
                    "empresa" => $this->nome,
                    "nif" => $this->nif,
                    "email" => $this->email,
                    "telefone" => $this->telefone,
                    "apolice_id" => $this->apolice,
                    "password" => $this->password,
                    "endereco" => $this->endereco,
                    "created_by" => Auth::user()->id ?? null,
                ]);


                if ($apolice) {
                    $pagamento = Pagamento_seguro::create([
                        "seguro_id" => $this->seguro,
                        "empresa_id" => $empresa->id,
                        "created_by" => Auth::user()->id ?? null,

                    ]);

                    if ($pagamento) {
                        foreach ($req->coberturas as $cobertura) {
                            Apolice_cobertura::create([
                                "apolice_id" => $this->apolice,
                                "cobertura_id" => $cobertura,
                                "created_by" => Auth::user()->id ?? null,
                            ]);
                        }

                        Mail::to($this->email)->send(new EmpresaMail($this->nome, $this->email, $this->password, $this->apolice));

                        return redirect()->route('empresas')->with("success", "Empresa $this->nome foi cadastrada com sucesso");
                    }


                    return redirect()->back()->withErrors(["error" => "Não foi possível cadastar a empresa $this->nome. Erro: 402"]);
                }

                return redirect()->back()->withErrors(["error" => "Não foi possível cadastar a empresa $this->nome. Erro: 401"]);
            }

            return redirect()->back()->withErrors(["error" => "Não foi possível cadastar a empresa $this->nome. Erro: 400"]);
        } catch (Exception $e) {
            return redirect()->back()->withErrors(["error" => "Algo ocorreu mail. Tenta novamente mais tarde"]);
        }
    }








    public function apagar(Empresa $empresa)
    {
        try {
            $this->nome = $empresa->empresa;
            if ($empresa->delete())
                return redirect()->back()->with("success", "Empresa $this->nome. apagada com sucesso");

            return redirect()->back()->withErrors(["error" => "Não foi possível apagar a empresa $this->nome."]);
        } catch (Exception $e) {
            return redirect()->back()->withErrors(["error" => "algo ocorreu mal, tenta novamente"]);
        }
    }


    public function editar(Empresa $empresa)
    {
        try {
            $empresa = $empresa;
            $seguros = Seguro::select("id", "seguro", "valor")->get();
            $coberturas = Cobertura::select("id", "cobertura", "valor", "descricao")->get();

            dd($coberturas);

            $dados = [
                "empresa" => $empresa,
                "seguros" => $seguros,
                "coberturas" => $coberturas,
            ];

            return view('empresas.cadastar', $dados);
        } catch (Exception $e) {
            return redirect()->back()->withErrors(["error" => "algo ocorreu mal, tenta novamente"]);
        }
    }


    public function mostrar(Empresa $empresa)
    {
        dd($empresa);
    }


    public function actualizar(EmpresaRequest $req, empresa $empresa)
    {
        try {
            $this->nome = $req->nome;
            $this->nif = $req->nif;
            $this->email = $req->email;
            $this->telefone = $req->telefone;

            $empresa = $empresa->update([
                "nome" => $this->nome,
                "email" => $this->email,
                "nif" => $this->nif,
                "endereco" => $this->apolice,
                "telefone" => $this->telefone,
            ]);


            if ($empresa)
                return redirect()->route("empresas")->with("success", "Empresa $this->nome atualizada com sucesso");

            return redirect()->back()->withErrors(["error" => "Não foi possível atualizar a empresa $this->nome."]);
        } catch (Exception $th) {
            return redirect()->back()->withErrors(["error" => "algo ocorreu mal, tenta novamente"]);
        }
    }
}
