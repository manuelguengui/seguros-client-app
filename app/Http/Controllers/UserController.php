<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\Login\loginRequest;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
   protected $id;
   protected $nome;
   protected $email;
   protected $telefone_principal;
   protected $telefone_opcional;
   protected $foto;
   protected $senha;
   protected $documento_de_identidade;
   protected $naturalidade;
   protected $provincia;
   protected $data_de_nascimento;
   protected $estada_civil;
   protected $altura;
   protected $residencio;
   protected $nivel_de_acesso_id;


  


   public function index()
   {
      if (Auth::user()) return redirect()->route("dashboard");
      return view("users.login");
   }


   public function login(loginRequest $req)
   {
      $req->validated();
      $user = Auth::attempt(["email" => $req->email, "password" => $req->password]);

      if(!$user) return redirect()->route("login")->withErrors(["email"=>"Email icorrecto", "password"=>"Palavra-passe incorrecto"]);

      Auth::login(User::where("email", $req->email)->first());

      return redirect()->route("dashboard");
   }




   public function get_users(Request $req){
      $users = User::select("id", "nome", "email", "sexo", "acesso", "N_Documento", "created_at", "updated_at", "created_by", "updated_by");

      if($req->search)
         $users->where("nome", "like", "%". $req. "%")->orWhere("N_Documento", "like", "%". $req."%");

      $users = $users->orderBy("created_at", "desc")->paginate(20);

      $parametros = [
         "users"=>$users,
      ];
      return view("users.index", $parametros);
   }
}
