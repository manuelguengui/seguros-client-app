<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;
use App\Models\Curso;
use App\Http\Requests\Curso\CursoRequest;

class CursoController extends Controller
{
  protected $curso;
  protected $inscricao;
  protected $mensalidade;
  protected $duracao;
  protected $imagem;
  protected $status;
  protected $descricao;


  public function index(Request $req)
  {
    $cursos = Curso::select("id", "curso", "inscricao", "mensalidade", "duracao", "imagem");

    if($req->search) {
      $cursos->where("curso", "like", "%".$req->search."%");
    }

    $cursos = $cursos->orderBy("created_at", "desc")->paginate(10);

    $parametros = [
      "cursos" =>  $cursos,
    ];


    return view("curso.index", $parametros);
  }

  public function create()
  {
    return view("curso.create");
  }

  
  public function store(CursoRequest $req)
  {
    $req->validated();

    $this->curso = $req->curso;
    $this->inscricao = (int)$req->inscricao;
    $this->mensalidade = (int)$req->mensalidade;
    $this->descricao = $req->descricao;
    $this->duracao = $req->duracao;
    $this->status = ($req->status) ? (true) : (false);

    if ($req->file("imagem")) {
      $file = $req->file("imagem");
      $this->imagem = time() . "_" . $file->getClientOriginalName();
      $file->move(public_path("curso"), $this->imagem ?? "");
    }
    $curso = Curso::create([
      "curso" => $this->curso,
      "inscricao" => $this->inscricao,
      "mensalidade" => $this->mensalidade,
      "descricao" => $this->descricao,
      "duracao" => $this->duracao,
      "imagem" => $this->imagem,
      "status" => $this->status
    ]);

    if ($curso) {
      return redirect()->back()->with("success", "Curso cadastrado com sucesso!");
    } else {
      return redirect()->back()->with("error", "Erro ao cadastrar o curso! <br> Tenta novamente mais tarde");
    }
  }


  public function delete(Curso $id)
  {
    $curso = $id;
    if ($curso->imagem && File::exists(public_path("curso"), $curso->imagem)) {
      File::delete(public_path("curso/" . $curso->imagem ?? ""));
    }
    if ($curso->delete()) {
      return redirect()->back()->with("success", "Curso apagado com sucesso!");
    } else {
      return redirect()->back()->with("error", "Erro ao apagar o curso! <br> Tenta novamente mais tarde");
    }
  }


  public function edit(Curso $id)
  {
    $curso = $id;

    return view("curso.create", compact("curso"));
  }

  public function update(CursoRequest $req, Curso $id)
  {
    // $req->validated();
    $curso = $id;

    $this->curso = $req->curso;
    $this->inscricao = (int)$req->inscricao;
    $this->mensalidade = (int)$req->mensalidade;
    $this->descricao = $req->descricao;
    $this->duracao = $req->duracao;
    $this->status = ($req->status) ? (true) : (false);


    if ($req->file("imagem")) {

      if ($curso->imagem && File::exists(public_path("curso"), $curso->imagem)) {
        File::delete(public_path("curso/" . $curso->imagem ?? ""));
      }

      $file = $req->file("imagem");
      $this->imagem = time() . "_" . $file->getClientOriginalName();
      $file->move(public_path("curso"), $this->imagem ?? "");
    }

    $curso->update([
      "curso" => $this->curso,
      "inscricao" => $this->inscricao,
      "mensalidade" => $this->mensalidade,
      "descricao" => $this->descricao,
      "duracao" => $this->duracao,
      "imagem" => $this->imagem ?? $curso->imagem,
      "status" => $this->status
    ]);

    if ($curso) {
      return redirect()->route("curso")->with("success", "Curso atualizado com sucesso!");
    } else {
      return redirect()->back()->with("error", "Erro ao atualizar o curso! <br> Tenta novamente mais tarde");
    }
  }
}
