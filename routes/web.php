<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CursoController;
use App\Http\Controllers\AlunoController;
use App\Http\Controllers\FormadorController;
use App\Http\Controllers\FuncionarioController;
use App\Http\Controllers\TarefaController;
use App\Http\Controllers\DocumentoController;








Route::get("/login", [UserController::class, "index"])->name("login");
Route::post("/login", [UserController::class, "login"])->name("login");


Route::group(["middleware" => "auth"], function () {


  Route::prefix('/')->group(function () {
    Route::get("", [DashboardController::class, "index"])->name("dashboard");
  });
  /**
   * Desenvolvedor: Manuel Guengui
   * Rotas para curso
   * **/
  Route::prefix('/cursos')->group(function () {

    Route::get("/", [CursoController::class, "index"])->name("curso");

    Route::get("/create", [CursoController::class, "create"])->name("curso.create");

    Route::post("/store", [CursoController::class, "store"])->name("curso.store");

    Route::get("/edit/{id}", [CursoController::class, "edit"])->name("curso.edit");

    Route::put("/update/{id}", [CursoController::class, "update"])->name("curso.update");

    Route::get("/delete/{id}", [CursoController::class, "delete"])->name("curso.delete");
  });


  /**
   * Desenvolvedor: Manuel Guengui
   * Rotas para usuário
   * **/
  Route::prefix('/users')->group(function () {
    Route::get("/", [UserController::class, "get_users"])->name("user");

    Route::get("/create", [UserController::class, "create"])->name("user.create");

    Route::post("/store", [UserController::class, "store"])->name("user.store");

    Route::get("/edit/{id}", [UserController::class, "edit"])->name("user.edit");

    Route::put("/update/{id}", [UserController::class, "update"])->name("user.update");
  });



  /**
   * Desenvolvedor: Manuel Guengui
   * Rotas para Alunos
   * **/
  Route::prefix('/alunos')->group(function () {
    Route::get("/", [AlunoController::class, "get_alunos"])->name("aluno");

    Route::get("/edit/{id}", [AlunoController::class, "edit"])->name("edit.aluno");

    Route::put("/update/{id}", [AlunoController::class, "update"])->name("update.aluno");

    Route::get("/show/{id}", [AlunoController::class, "show"])->name("show.aluno");

    Route::get("/delete/{id}", [AlunoController::class, "delete"])->name("delete.aluno");
  });



  /**
   * Desenvolvedor: Manuel Guengui
   * Rotas para Formador
   * **/
  Route::prefix('/formadors')->group(function () {
    Route::get("/", [FormadorController::class, "get_formadores"])->name("formadors");
    Route::get("/edit/{id}", [FormadorController::class, "edit"])->name("edit.formadors");

    Route::put("/update/{id}", [FormadorController::class, "update"])->name("update.formadors");

    Route::get("/show/{id}", [FormadorController::class, "show"])->name("show.formadors");

    Route::get("/delete/{id}", [FormadorController::class, "delete"])->name("delete.formadors");
  });




  Route::prefix('/funcionario')->group(function () {
    Route::get("/", [FuncionarioController::class, "get_funcionarios"])->name("funcionario");

    Route::get("/edit/{id}", [FuncionarioController::class, "edit"])->name("edit.funcionario");

    Route::put("/update/{id}", [FuncionarioController::class, "update"])->name("update.funcionario");

    Route::get("/show/{id}", [FuncionarioController::class, "show"])->name("show.funcionario");

    Route::get("/delete/{id}", [FuncionarioController::class, "delete"])->name("delete.funcionario");
  });



  Route::prefix('/tarefas')->group(function () {
    Route::get("/", [TarefaController::class, "index"])->name("tarefa");

    Route::get("/create", [TarefaController::class, "create"])->name("create.tarefa");

    Route::post("/store", [TarefaController::class, "store"])->name("store.tarefa");

    Route::get("/edit/{id}", [TarefaController::class, "edit"])->name("edit.tarefa");

    Route::put("/update/{id}", [TarefaController::class, "update"])->name("update.tarefa");

    Route::get("/show/{id}", [TarefaController::class, "show"])->name("show.tarefa");

    Route::get("/delete/{id}", [TarefaController::class, "delete"])->name("delete.tarefa");
  });




  Route::prefix('/documentos')->group(function () {
    Route::get("/", [DocumentoController::class, "index"])->name("documentos");
  });
});
