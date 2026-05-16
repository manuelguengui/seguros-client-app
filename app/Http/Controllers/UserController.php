<?php

namespace App\Http\Controllers;


use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\Login\loginRequest;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\user\UserRequest;
use App\Http\Controllers\Util\cadastrarController;
use App\Mail\User\Cadastro;
use App\Mail\User\Code;
use App\Mail\User\Recuperer_senha;
use Illuminate\Support\Facades\Mail;
use Exception;
use PhpParser\Node\Stmt\TryCatch;

class UserController extends Controller
{
   protected $id;
   protected $nome;
   protected $email;
   protected $perfil;
   protected $password;
   protected $doc;
   protected $doc_num;
   protected $data_nascimento;
   protected $tel;
   protected $tel_op;
   protected $sexo;
   protected $residencia;
   protected $foto;
   protected $curso;
   protected $periodo;
   protected $code;



   public function index(Request $req)
   {
      $users = User::select("users.id", "users.nome", "users.email", "users.perfil", "users.created_at", "users.updated_at", "uc.nome as created_by", "uu.nome as updated_by")
         ->leftJoin("users as uc", "uc.id", "=", "users.created_by")
         ->leftJoin("users as uu", "uu.id", "=", "users.updated_by");

      if ($req->search)
         $users->where("users.nome", "likes", "%$req->search%")->orWhere("users.email", "like", "%$req->search%");

      $users = $users->paginate(10);

      $dados = [
         "users" => $users,
      ];

      return view("users.index", $dados);
   }



   public function cadastro()
   {

      return view("users.cadastrar");
   }




   public function cadastrar(UserRequest $req)
   {

      try {
         $this->nome = $req->nome;
         $this->email = $req->email;
         $this->password = cadastrarController::gerar_password();
         $this->perfil = $req->perfil;

         Mail::to($this->email)->send(new Cadastro($this->nome, $this->email, $this->password));
         $user = User::create([
            "nome" => $this->nome,
            "email" => $this->email,
            "perfil" => $this->perfil,
            "password" => Hash::make($this->password),
            "created_by" => Auth::user()->id ?? null,
         ]);


         if ($user) return redirect()->route('usuarios')->with("success", "O usuário $this->nome foi cadastrado com sucesso");

         return redirect()->back()->withErrors(["error" => "Não foi possível cadastrar o usuário $this->nome."]);
      } catch (Exception $e) {
         return redirect()->back()->withErrors(["error" => "Algo ocorreu mai, tenta novamente"]);
      }
   }





   public function apagar(User $user)
   {
      $user->update([
         "deleted_by" => Auth::user()->id ?? null,
      ]);
      if ($user->delete())
         return redirect()->back()->with("success", "O usuário  foi eliminado com sucesso.");

      return redirect()->back()->withErrors(["error" => "Não foi possível eliminar o usuário."]);
   }


   public function editar(User $user)
   {
      $user = $user;

      $dados = [
         "user" => $user,
      ];

      return view('users.cadastrar', $dados);
   }


   public function mostrar(User $user)
   {
      dd($user);
   }


   public function actualizar(Request $req, User $user)
   {

      $this->nome = $req->nome;
      $this->email = $req->email;
      $this->perfil = $req->perfil;

      $user = $user->update([
         "nome" => $this->nome,
         "email" => $this->email,
         "perfil" => $this->perfil,
         "updated_by" => Auth::user()->id ?? null,
      ]);


      if ($user) return redirect()->route('usuarios')->with("success", "O usuário $this->nome foi actualizado com sucesso");
      return redirect()->back()->withErrors(["error" => "Não foi possível actualizar o usuário $this->nome."]);
   }



   public function login()
   {
      if (Auth::user())
         return redirect()->route("dashboard");


      return view("users.login");
   }
   public function logar(Request $req)
   {
      if (Auth::user())
         return redirect()->route("dashboard");

      $credentials = request()->validate(
         [
            "email" => ["required", "email"],
            "password" => ["required"],
         ],
         [
            "email.required" => "O campo email é obrigatório.",
            "email.email" => "O campo email deve ser um endereço de email válido.",
            "password.required" => "O campo senha é obrigatório.",
         ]
      );


      $user = User::where("email", $credentials["email"])->first();

      // eiEOeS
      if ($user->password == (Hash::check($req->password, $user->password))) {


         if (Auth::attempt(["email" => $req->email, "password" => $req->password])) {
            Auth::login(Auth::user());
            return redirect()->route("dashboard");
         }

         return redirect()->back()->withErrors(["credenciais" => "As credenciais fornecidas são inválidas."]);
      }

      return redirect()->back()->withErrors(["credenciais" => "As credenciais fornecidas são inválidas."]);
   }



   public function recuperar_senha(Request $req)
   {

      try {

         $this->email = $req->email;
         $dados = [];
         $user = User::where("email", $this->email)->first();


         if (Auth::user())
            return redirect()->route("dashboard");


         if ($req->code) {
            $this->code = $req->code;
            $this->password = cadastrarController::gerar_password();



            Mail::to($this->email)->send(new Recuperer_senha($user->nome, $this->email, $this->password));
            if (User::where([
               ["email", $this->email],
               ["code", $this->code]
            ])->update(["password" => (Hash::make($this->password))])) {



               return redirect()->route('login')->with("success", "Enviamos nova senha para $this->email");
            }


            return back()->withErrors(["email" => "Email ou código incorrecto"]);
         }





         if ($this->email) {
            $this->code = cadastrarController::gerar_password();

            Mail::to($this->email)->send(new Code($user->nome, $this->email, $this->code));
            if (User::where("email", $this->email)->update(["code" => $this->code])) {

               $dados = [
                  "code" => true,
                  "email" => $this->email
               ];
               return view('users.recuperar_senha', $dados);
            }


            return back()->withErrors(["email" => "Email não existe"]);
         }

         return view('users.recuperar_senha', $dados);
      } catch (Exception $e) {

         return back()->withErrors(["error" => "Algo ocorreu mal, tenta nova novamento"]);
      }
   }

   public function sair(){
      Auth::logout();
      Auth::clearResolvedInstances();
      Auth::forgetUser();
      return redirect()->route("dashboard");
   
   }
}
