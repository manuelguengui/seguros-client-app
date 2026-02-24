<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;


class LoginController extends Controller
{
    public function login()
    {
        if (Auth::id())
            return view("admin.dashboard");

        return view("login");
    }

    public function authenticate(Request $request)
    {
        $request->validate(
            [
                "email" => ["required", "email"],
                "password" => ["required"],
            ],
            [
                "email.required" => "Preencha o email",
                "email.email" => "Coloca um email válido",
                "password.required" => "Preencha a palavra-passe",

            ]
        );

        if (!Auth::attempt(["email" => $request->email, "password" => $request->password])) {
            return redirect("login")->withErrors([
                "email" => "Email não encontrado",
                "password" => "Password não encontrada",
            ]);
        }

        return view("admin.dashboard");
    }
}
