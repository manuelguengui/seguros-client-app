<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\UserController;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class PerfilController extends UserController
{
    public function perfil(){
        $user = User::where("id", Auth::user()->id)->get();

        $dados = [
            "user"=>$user,
        ];
        return view('perfil.index', $dados);

    }
}
