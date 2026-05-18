<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Empresa;
use App\Http\Requests\empresa\LoginRequest;

class EmpresaController extends Controller
{
    public function logar(LoginRequest $req)
    {


        $empresa = Empresa::where("email", $req->email)->first();

        // dd(Hash::check($req->password, $empresa->password));

        // if (!$empresa || !Hash::check($req->password, $empresa->password)) {
        //     return redirect()->back()->withErrors([
        //         "email" => "Credenciais inválidas",
        //         "password" => "Credenciais inválidas",
        //     ]);
        // }

        session()->put("empresa", $empresa);

        return redirect()->route("home");
    }

    public function sair()
    {
        session()->forget("empresa");
        return redirect()->route("home");
    }
}


