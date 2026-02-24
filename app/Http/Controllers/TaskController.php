<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TaskController extends Controller
{
    public function index(){
        return view("admin.task.task");
    }

    public function teste(Request $request){

    

        $r = Storage::disk("public")->putFileAs("/", $request->file("logo"), "logo.png");
        dd($r);
    }
}
