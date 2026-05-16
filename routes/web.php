<?php

use App\Http\Controllers\CoberturaController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DocumentoController;
use App\Http\Controllers\EmpresasController;
use App\Http\Controllers\SeguroController;
use App\Http\Controllers\PagamentoSeguroController;
use App\Http\Controllers\SinistroController;
use App\Http\Controllers\AgendamentoController;
use App\Http\Controllers\PerfilController;


Route::get("/login", [UserController::class, "login"])->name("login");
Route::post("/logar", [UserController::class, "logar"])->name("logar");
Route::get("/recuperar_senha", [UserController::class, "recuperar_senha"])->name("recuperar_senha");
Route::post("/recuperar_senha", [UserController::class, "recuperar_senha"])->name("recuperar");

Route::middleware("auth")->group(function () {

  Route::get("/", [DashboardController::class, "dashboard"])->name("dashboard");


  Route::prefix("/coberturas")->group(function () {
    Route::get("/", [CoberturaController::class, "index"])->name("coberturas");
    Route::get("/cadastro", [CoberturaController::class, "cadastro"])->name("cadastro_cobertura");
    Route::post("/cadastrar", [CoberturaController::class, "cadastrar"])->name("cadastrar_cobertura");


    Route::get("/apagar/{cobertura}", [CoberturaController::class, "apagar"])->name("apagar_cobertura");
    Route::get("/editar/{cobertura}", [CoberturaController::class, "editar"])->name("editar_cobertura");
    Route::put("/actualizar/{cobertura}", [CoberturaController::class, "actualizar"])->name("actualizar_cobertura");
    Route::get("/mostrar/{cobertura}", [CoberturaController::class, "mostrar"])->name("mostrar_cobertura");
  });


  Route::prefix("/agendamentos")->group(function () {
    Route::get("/", [AgendamentoController::class, "index"])->name("agendamentos");
    // Route::get("/cadastro", [AgendamentoController::class, "cadastro"])->name("cadastro_agendamento");
    Route::post("/cadastrar", [AgendamentoController::class, "cadastrar"])->name("cadastrar_agendamento");

    Route::get("/apagar/{agendamento}", [AgendamentoController::class, "apagar"])->name("apagar_agendamento");
    Route::get("/editar/{agendamento}", [AgendamentoController::class, "editar"])->name("editar_agendamento");
    Route::put("/actualizar/{agendamento}", [AgendamentoController::class, "actualizar"])->name("actualizar_agendamento");
  });


  Route::prefix("/seguro")->group(function () {
    Route::get("/", [SeguroController::class, "index"])->name("seguro");
    Route::get("/cadastro", [SeguroController::class, "cadastro"])->name("cadastro_seguro");
    Route::post("/cadastrar", [SeguroController::class, "cadastrar"])->name("cadastrar_seguro");


    Route::get("/apagar/{seguro}", [SeguroController::class, "apagar"])->name("apagar_seguro");
    Route::get("/editar/{seguro}", [SeguroController::class, "editar"])->name("editar_seguro");
    Route::put("/actualizar/{seguro}", [SeguroController::class, "actualizar"])->name("actualizar_seguro");
    Route::get("/mostrar/{seguro}", [SeguroController::class, "mostrar"])->name("mostrar_seguro");
  });



  Route::prefix("/pagamentos")->group(function () {

    Route::get("/", [PagamentoSeguroController::class, "index"])->name("pagamentos");

    Route::get("/cadastro/{empresa}/{seguro}/{pagamento}", [PagamentoSeguroController::class, "cadastro"])->name("cadastro_pagamento"); // actualizar seguro vencido da empresa

    Route::post("/cadastrar/{seguro}/{empresa}", [PagamentoSeguroController::class, "cadastrar"])->name("cadastrar_pagamento"); // actualizar seguro vencido da empresa

    // Apagar pagamento de seguro efectuado
    Route::get("/apagar/{pagamento}", [PagamentoSeguroController::class, "apagar"])->name("apagar_pagamento");

    //Actualizar pagamento de seguro efectuado
    Route::get("/editar/{empresa}/{seguro}/{pagamento}", [PagamentoSeguroController::class, "editar"])->name("editar_pagamento");

    Route::put("/actualizar/{pagamento}", [PagamentoSeguroController::class, "actualizar"])->name("actualizar_pagamento");
  });


  Route::prefix("/sinistros")->group(function () {
    Route::get("/", [SinistroController::class, "index"])->name("sinistros");
    // Route::get("/cadastro", [SinistroController::class, "cadastro"])->name("cadastro_empresa");
    // Route::post("/cadastrar", [SinistroController::class, "cadastrar"])->name("cadastrar_empresa");


    // Route::get("/mostrar/{empresa}", [SinistroController::class, "mostrar"])->name("mostrar_empresa");
    // Route::get("/editar/{empresa}", [SinistroController::class, "editar"])->name("editar_empresa");
    // Route::put("/actualizar/{empresa}", [SinistroController::class, "actualizar"])->name("actualizar_empresa");
    // Route::get("/apagar/{empresa}", [SinistroController::class, "apagar"])->name("apagar_empresa");
  });




  Route::prefix("/empresas")->group(function () {
    Route::get("/", [EmpresasController::class, "index"])->name("empresas");
    Route::get("/cadastro", [EmpresasController::class, "cadastro"])->name("cadastro_empresa");
    Route::post("/cadastrar", [EmpresasController::class, "cadastrar"])->name("cadastrar_empresa");


    Route::get("/mostrar/{empresa}", [EmpresasController::class, "mostrar"])->name("mostrar_empresa");
    Route::get("/editar/{empresa}", [EmpresasController::class, "editar"])->name("editar_empresa");
    Route::put("/actualizar/{empresa}", [EmpresasController::class, "actualizar"])->name("actualizar_empresa");
    Route::get("/apagar/{empresa}", [EmpresasController::class, "apagar"])->name("apagar_empresa");
  });


  Route::prefix("/usuarios")->group(function () {
    Route::get("/", [UserController::class, "index"])->name("usuarios");
    Route::get("/cadastro", [UserController::class, "cadastro"])->name("cadastro_usuarios");
    Route::post("/cadastrar", [UserController::class, "cadastrar"])->name("cadastar_usuarios");

    Route::get("/mostrar/{user}", [UserController::class, "mostrar"])->name("mostrar_usuarios");
    Route::get("/editar/{user}", [UserController::class, "editar"])->name("editar_usuarios");
    Route::put("/actualizar/{user}", [UserController::class, "actualizar"])->name("actualizar_usuarios");
    Route::get("/apagar/{user}", [UserController::class, "apagar"])->name("apagar_usuarios");
    Route::get("/sair", [UserController::class, "sair"])->name("sair_usuarios");
  });




  // perfil
   Route::prefix("/perfil")->group(function () {
    Route::get("/", [UserController::class, "index"])->name("perfil");
    
  });



});
