<?php

use App\Http\Controllers\AlunoController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AutenticarController;
use App\Http\Controllers\SaveController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use Barryvdh\DomPDF\Facade\Pdf;


Route::get("pdf", function(){
   $pdf = Pdf::loadView('pdf');
    return $pdf->stream();
});


Route::get("/home", function () {
    return view("teste");
});

Route::get("/login", [AutenticarController::class, "index"])->name("login");
Route::get("save", [SaveController::class, "index"])->name("save");
Route::post("authenticate", [AutenticarController::class, "autenticar"])->name("authenticate");
Route::get("/logout", [AutenticarController::class, "logout"])->name("logout");

// Route::group(["middleware" => "auth"], function () {
  Route::get("/", [DashboardController::class, "index"])->name("dashboard");
  Route::get("/perfil/{id?}", [UserController::class, "geUserProfil"])->name("perfil");



  Route::group(["prefix" => "aluno"], function () {
    Route::get("/alunos", [AlunoController::class, "get_alunos"])->name("aluno.alunos");
    Route::get("/cadastro", [AlunoController::class, "index"])->name("aluno.cadastro");
    // Route::get("/curso/{id?}", [AlunoController::class, "get_curso_periodo"])->name("aluno.get_curso_periodo");
    Route::post("/cadastrar", [AlunoController::class, "cadastrar_aluno"])->name("aluno.cadastrar");
  });


  //   Route::group(["prefix"=>"tasks"], function(){
  //     Route::get("/task", [TaskController::class, "index"])->name("tasks.index");
  //     Route::get("/task-done", [TaskController::class, "done"])->name("tasks.done");
  //     Route::get("create", [TaskController::class, "create"])->name("task.create");
  //     Route::post("store", [TaskController::class, "store"])->name("task.store");
  //     Route::get("done/{task}", [TaskController::class, "done_store"])->name("task.done_store");
  //     Route::get("undone/{task}", [TaskController::class, "undone_store"])->name("task.undone_store");
  //   });



// });
