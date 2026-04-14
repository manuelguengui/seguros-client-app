<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SaveController extends Controller
{
    public function index(){
         if(Auth::user()) return redirect()->route("dashboard");

        return view("recuperar_senha");
    }
}
