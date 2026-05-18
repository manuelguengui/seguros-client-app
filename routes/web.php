<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ContactoController;
use App\Http\Controllers\SobreController;
use App\Http\Controllers\InformacaoController;
use App\Http\Controllers\SeguroController;
use App\Http\Controllers\ApoliceController;
use App\Http\Controllers\EmpresaController;
use App\Http\Controllers\SinistroController;



Route::get('/', [HomeController::class, "index"])->name('home');

Route::get('/contacto', [ContactoController::class, "index"])->name('contacto');
Route::get('/sobre', [SobreController::class, "index"])->name('sobre');
Route::get('/informacao', [InformacaoController::class, "index"])->name('informacao');


Route::get('/editar', [SeguroController::class, "RenovarSeguro"])->name('editar_seguro');

Route::prefix("/sinistros")->group(function () {
  Route::get('/sinistros', [SinistroController::class, "index"])->name('sinistros');
  Route::get('/reportar', [SinistroController::class, "reportar"])->name('reportar');
  Route::get('/sinistro_detalhe/{sinistro}', [SinistroController::class, "sinistro_detalhe"])->name('sinistro_detalhe');
  Route::post('/mensagem', [SinistroController::class, "mensagem"])->name('mensagem');
  Route::post('/reportar', [SinistroController::class, "reportar_sisnistro"])->name('reportar_sisnistro');
});



Route::prefix("/sinistros")->group(function () {
  Route::get('/seguro', [SeguroController::class, "index"])->name('seguro');
  Route::put('/agendar', [SeguroController::class, "agendar"])->name('agendar');
});





Route::get('/apolice', [ApoliceController::class, "index"])->name('apolice');

Route::post('/logar', [EmpresaController::class, "logar"])->name('logar');
Route::get('/sair', [EmpresaController::class, "sair"])->name('sair');


// Route::get("/pdf", function(){
//   return view("pdf");
// });
