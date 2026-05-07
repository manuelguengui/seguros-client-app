<?php

namespace App\Http\Controllers;


use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\Login\loginRequest;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\user\UserRequest;
use App\Http\Controllers\AlunoController;
use App\Models\Curso;
use Illuminate\Support\Facades\Mail;
use App\Mail\cadastro\CadastrarMail;
use App\Http\Controllers\Util\HelperUsers;


class UserController extends Controller
{
   protected $id;
   protected $nome;
   protected $email;
   protected $password;
   protected $doc;
   protected $doc_num;
   protected $data_nascimento;
   protected $tel;
   protected $tel_op;
   protected $sexo;
   protected $user;
   protected $residencia;
   protected $foto;
   protected $curso;
   protected $periodo;





   public function index()
   {
      if (Auth::user()) return redirect()->route("dashboard");
      return view("users.login");
   }


   public function login(loginRequest $req)
   {
      $req->validated();
      $user = Auth::attempt(["email" => $req->email, "password" => $req->password]);

      if (!$user) return redirect()->route("login")->withErrors(["email" => "Email icorrecto", "password" => "Palavra-passe incorrecto"]);

      Auth::login(User::where("email", $req->email)->first());

      return redirect()->route("dashboard");
   }




   public function get_users(Request $req)
   {
      $users = User::select("id", "nome", "email", "sexo", "user", "doc_num", "created_at", "updated_at", "created_by", "updated_by");

      if ($req->search)
         $users->where("nome", "like", "%" . $req . "%")->orWhere("doc_num", "like", "%" . $req . "%");

      $users = $users->orderBy("created_at", "desc")->paginate(10);

      $parametros = [
         "users" => $users,
      ];
      return view("users.index", $parametros);
   }


   public function create()
   {
      $cursos = Curso::select("id", "curso")->orderBy("curso", "asc")->get();

      $parametros = [
         "cursos" => $cursos,
      ];
      return view("users.create", $parametros);
   }



   /**
    * Cadastrar usuario no sistema.
    *
    * @return O usuário se haver sucesso
    * @return 400 se haver erro
    */
   private function cadastrar_informacao_pessoal(Request $req)
   {
      $this->nome = $req->nome;
      $this->email = $req->email;
      $this->data_nascimento = $req->data_nascimento;
      $this->doc = $req->doc;
      $this->doc_num = $req->doc_num;
      $this->data_nascimento = $req->data_nascimento;
      $this->tel = $req->tel;
      $this->tel_op = $req->tel_op;
      $this->sexo = $req->sexo;
      $this->user = $req->user;
      $this->residencia = $req->residencia;
      $this->password = HelperUsers::GENERATE_PW();

      if ($req->file("foto")) {
         $file = $req->file("foto");
         $this->foto = time() . "_" . $file->getClientOriginalName();
         $file->move(public_path("user"), $this->foto ?? "");
      }

      $user = User::create([
         'nome' => $this->nome,
         'email' => $this->email,
         'data_nascimento' => $this->data_nascimento,
         'password' => $this->password,
         'doc' => $this->doc,
         'doc_num' => $this->doc_num,
         'data_nascimento' => $this->data_nascimento,
         'tel' => $this->tel,
         "tel_op" => $this->tel_op,
         "sexo" => $this->sexo,
         "user" => $this->user,
         "password" => Hash::make($this->password),
         "residencia" => $this->residencia,
         "foto" => $this->foto,
         "created_by" => Auth::user()->id,
      ]);

      if ($user) return $user;

      return "400";
   }


   public function store(UserRequest $req)
   {


      // Y5bPhfko



      $user = $this->cadastrar_informacao_pessoal($req);
      $this->curso = $req->curso;
      $this->periodo = $req->periodo;
      $this->id = $user->id;


      if ($user == "400") return redirect()->back()->withErrors(["error" => "Ups! :( algo correu mal ao cadastrar informaçoes pessoais <br> Tenta novamente mais tarde"]);

      if ($req->user == config("UserTable.USUARIO")[0] || $req->user == config("UserTable.USUARIO")[1]) {
         $req->validate(
            [
               "curso" => ["required"],
               "periodo" => ["required", "in:" . implode(",", config("CursoTable.PERIODO"))],
            ],
            [
               "curso.required" => "Selecione curso",
               "periodo.required" => "Selecione periodo",
               "periodo.in" => "Selecione invalido",
            ]
         );
      }



      if ($req->user == config("UserTable.USUARIO")[0]) {


         $aluno = new AlunoController;
         $aluno->matricular($this->id,  $this->curso, $this->periodo);

         if ($aluno == "400") return redirect()->back()->withErrors(["error" => "Ups! :( algo correu mal ao matricular o aluno <br> Tenta novamente"]);


      } else if ($req->user == config("UserTable.USUARIO")[0]) {

         $formador = new FormadorController;
         $formador->cadastrar($this->id,  $this->curso, $this->periodo);

         if ($formador == "400") return redirect()->back()->withErrors(["error" => "Ups! :( algo correu mal ao cadastrar o formador <br> Tenta novamente"]);
      }

      Mail::to($req->email)->send(new CadastrarMail($this->password, $this->user, $this->email, $this->nome, $this->curso));

      return redirect()->back()->with("success", "$req->user Cadastrado com sucesso");
   }
}
