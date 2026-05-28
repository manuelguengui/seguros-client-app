<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sinistro;
use App\Models\Imagem_sinistro;
use App\Mail\Mensagem;
use Illuminate\Support\Facades\Mail;
use Exception;

class SinistroController extends Controller
{
    public function index()
    {
        if (!session()->has("empresa")) {
            return redirect()->route("home")->withErrors(["sessao" => "Faça login para aceder a esta página."]);
        }


        $sinistros = Sinistro::where("empresa_id", session('empresa')->id)->get();

        return view("sinistro.index", compact("sinistros"));
    }


    public function reportar()
    {
        if (!session()->has("empresa")) {
            return redirect()->route("home")->withErrors(["sessao" => "Faça login para aceder a esta página."]);
        }

        return view("sinistro.reportar");
    }


    public function reportar_sisnistro(Request $req)
    {



        $req->validate([
            "sinistro" => ["required"],
            "data" => ["required"],
            "imagens" => ["required"],
            "imagens.*" => ["required"],
            "descricao" => ["min:5"],
        ], [
            "sinistro.required" => "O campo sinistro é obrigatório",
            "data.required" => "O campo data é obrigatório",
            "imagens.required" => "O campo imagens é obrigatório",
            "imagens.*.required" => "Cada imagem é obrigatória",
            "descricao.required" => "O campo descrição é obrigatório",
        ]);

        if (!session()->has("empresa")) {
            return redirect()->route("home")->withErrors(["sessao" => "Faça login para aceder a esta página."]);
        }

        try {


            $sisistro = Sinistro::create([
                "sinistro" => $req->sinistro,
                "empresa_id" => session("empresa")->id ?? null,
                "data" => $req->data,
                "descricao" => $req->descricao,
            ]);




            if ($sisistro) {
                if ($req->file("imagens")) {

                    foreach ($req->file("imagens") as $key => $file) {
                        $imagen = time() . "_" . $key . "_" . $file->getClientOriginalName();
                        $file->move(public_path("sinistro/"), $imagen ?? "");

                        Imagem_sinistro::create([
                            "imagem" => $imagen,
                            "sinistro_id" => $sisistro->id
                        ]);
                    }
                    return back()->with("success", "Sinistro reportado com sucesso");
                }

                return back()->with("success", "Reportaste o sinistro sem imagem");
            }
            return back()->withErrors(["error" => "Não foi possível registrar este sinistro"]);
        } catch (Exception $th) {
            dd($th);
            return back()->withErrors(["error" => "Algo ocoreu mal, tenta novamente"]);
        }
    }





    public function sinistro_detalhe(Sinistro $sinistro)
    {

        return view("sinistro.detalhe", compact("sinistro"));
    }

    public function mensagem(Request $req)
    {
        $req->validate(
            [
                "mensagem" => ["required"],
                "assunto" => ["required"],
            ],
            [
                "mensagem.required" => "O campo mensagem é obrigatório",
                "assunto.required" => "O campo assunto é obrigatório",
            ]
        );

        $empresa = session("empresa");
        try {
            Mail::to(config('app.email'))->send(new Mensagem($empresa, $req->assunto, $req->mensagem));

            return back()->with("success", "Mensagem enviada");
        } catch (Exception $th) {
            return back()->withErrors(["error" => "algo ocorreu mal, tenta novamente"]);
        }
    }
}
