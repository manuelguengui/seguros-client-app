<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\UserController;

use App\Models\User;

class AutenticarController extends UserController
{
    public function index()
    {
        if (Auth::user()) return redirect()->route("dashboard");

        return view("login");
    }

    public function autenticar(Request $request)
    {

        $request->validate([
            "email" => "required|email",
            "senha" => "required"
        ]);

        $usuario = User::where('email', $request->email)->with('funcionario')->first();

        if ($usuario && $usuario->funcionario && Hash::check($request->senha, $usuario->funcionario->senha)) {

            Auth::login($usuario);

            return redirect()->route("dashboard");
        } else {
            return back()->withErrors(["email" => "Credenciais inválidas."]);
        }
    }


    public function logout()
    {
        
        Auth::logout();
        return redirect()->route("login");
    }   
}
