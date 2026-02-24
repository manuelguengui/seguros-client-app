<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class SaveController extends Controller
{
    public function save(){
        if(Auth::id())
            return view("admin.dashboard");
        return view("save");
    }
}
