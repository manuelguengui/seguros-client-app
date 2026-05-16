<?php

namespace App\Http\Controllers\Util;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class cadastrarController extends Controller
{
    static function gerar_password(){
        $password = "";

        for($i = 0; $i < 6; $i++){
            $password .= "r2Sy5e4OiFTNEMa4qYqflYS2Jh4xcBeh"[rand(0, strlen("r2Sy5e4OiFTNEMa4qYqflYS2Jh4xcBeh") - 1)];
        }

        return $password;
    }
}
