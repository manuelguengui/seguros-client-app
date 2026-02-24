<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\SaveController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\PdfController;
use Illuminate\Support\Facades\Route;





Route::get("/", [DashboardController::class, "index"])->name("home");

Route::get("/pdf", [PdfController::class, "index"])->name("pdf");
Route::get("/login", [LoginController::class, "login"])->name("login");
Route::get("save", [SaveController::class, "save"])->name("save");
Route::post("authenticate", [LoginController::class, "authenticate"])->name("authenticate");


Route::group(["middleware" => "auth"], function () {
  Route::get("task", [TaskController::class, "index"])->name("task");

  Route::group(["prefix"=>"student"], function(){
    Route::get("student", [StudentController::class, "index"])->name("student.index");
    Route::get("create", [StudentController::class, "create"])->name("student.create");
    Route::post("create_next", [StudentController::class, "next"])->name("student.create_next");
    Route::post("create", [StudentController::class, "create"])->name("student.create_prev");
    Route::post("store", [StudentController::class, "store"])->name("student.store");
  });

});