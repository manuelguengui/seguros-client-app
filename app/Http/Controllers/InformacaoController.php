<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class InformacaoController extends Controller
{
    public function index(){
        return view("informacao");
    }
}
