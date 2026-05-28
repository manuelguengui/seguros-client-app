<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Empresa;
use App\Http\Requests\empresa\LoginRequest;
use Exception;
use Illuminate\Support\Facades\Mail;
use App\Http\Controllers\Util\cadastrarController;
use App\Mail\Recuperer_senha;
use App\Mail\Code;


class EmpresaController extends Controller
{

    protected $password;
    protected $email;
    protected $code;
    public function logar(LoginRequest $req)
    {


        $empresa = Empresa::where("email", $req->email)->first();

        // dd(Hash::check($req->password, $empresa->password));

        if (!$empresa) {
            return redirect()->back()->withErrors([
                "email" => "Credenciais inválidas",
                "password" => "Credenciais inválidas",
            ]);
        }

        if ($empresa->password == (Hash::check($req->password, $empresa->password))) {
            session()->put("empresa", $empresa);
            return redirect()->route("home");
        }

        return redirect()->back()->withErrors([
            "email" => "Credenciais inválidas",
            "password" => "Credenciais inválidas",
        ]);
    }

    public function sair()
    {
        session()->forget("empresa");
        return redirect()->route("home");
    }


    public function recuperar_senha(Request $req)
    {
        if (session("empresa"))
            return redirect()->route("dashboard");

        try {

            $this->email = $req->email;
            $dados = [];
            $empresa = Empresa::where("email", $this->email)->first();
            // if (!$empresa) return redirect()->back()->with("email", "Email encontrado");

            if ($req->code) {
                $this->code = $req->code;
                $this->password = cadastrarController::gerar_password();



                Mail::to($this->email)->send(new Recuperer_senha($empresa->empresa, $this->email, $this->password));
                if (Empresa::where([
                    ["email", $this->email],
                    ["code", $this->code]
                ])->update(["password" => (Hash::make($this->password))])) {



                    return redirect()->back()->with("success", "Enviamos nova senha para $this->email");
                }


                return back()->withErrors(["credencial" => "Email ou código incorrecto"]);
            }





            if ($this->email) {
                $this->code = cadastrarController::gerar_password();

                Mail::to($this->email)->send(new Code($empresa->empresa, $this->email, $this->code));
                if (Empresa::where("email", $this->email)->update(["code" => $this->code])) {

                    $dados = [
                        "code" => true,
                        "email" => $this->email
                    ];
                    return view('recuperar_senha', $dados);
                }


                return back()->withErrors(["credencial" => "Email não existe"]);
            }

            return view('recuperar_senha', $dados);
        } catch (Exception $e) {
            // dd($e);
            return back()->withErrors(["error" => "Algo ocorreu mal, tenta nova novamento"]);
        }
    }

    public function alterar_palavra_passe()
    {
        if (session("empresa"))
            return view("empresa.alterar_palavra_passe");
        return back()->widthErrors(["sessao" => "Precisas iniciar sessão"]);
    }


    public function actualizar_palavra_passe(Request $req)
    {
        if (!session("empresa"))
            return back()->widthErrors(["sessao" => "Precisas iniciar sessão"]);

        $req->validate(
            [
                "password" => ["required"],
                "nova_password" => ["required", "same:confir_nova_password", "min:6", "different:password"],
                "confir_nova_password" => ["required"],
            ],
            [
                "password.required" => "A palavra-passe atual é obrigatória",
                "nova_password.required" => "A nova palavra-passe é obrigatória",
                "confir_nova_password.required" => "A confirmação da nova palavra-passe é obrigatória",
                "nova_password.same" => "A nova palavra-passe deve ser igual a confirmação da nova palavra-passe",
                "nova_password.min" => "A nova palavra-passe deve conter no mínimo 6 caracteres",
                "nova_password.different" => "A nova palavra-passe deve ser diferente da palavra-passe atual"
            ]
        );

        try {

            $empresa  = Empresa::select("password")->find(session("empresa")->id);

            if (!($req->password == (Hash::check($req->password, $empresa->password))))
                return back()->withErrors(["password" => "Password incorreta"]);

            if (empresa::where("id", session("empresa")->id)->update(["password" => Hash::make($req->nova_password)]))
                return back()->with("success", "A tua palavra-passe foi alterada com sucesso");

            return back()->withErrors(["error" => "Não foi possível alterar sua palavra-passe"]);
        } catch (Exception $th) {
            return back()->withErrors(["error" => "Algo ocorreu mal, tente novamente "]);
        }
    }
}
