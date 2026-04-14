<?php

namespace App\Http\Controllers;

use App\Http\Requests\Validar_cadastro_user;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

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


   public function geUserProfil($id = null)
   {
      if (empty($id)) {
         $this->id = Auth::id();
      } else {
         $this->id = $id;
      }

      $user = User::find($this->id);
      $user = [
         "user" => $user
      ];


      return view("autenticado.perfil", $user);
   }



    /**
     * Cadastrar usuário na base de dados.
     *
     * @param  Request
     * @return 400 = Já existe um usuário com este documento de identidade, mas com um email diferente.
     * @return 401 = Já existe um usuário com este email .
     * @return Request.
     */
   protected function cadastrar_user(Request $request)
   {
      $user = User::where('documento_de_identidade', $request->documento_de_identidade)->first();

      if($user) {
         if($user->email != $request->email){
            //"Já existe um usuário com este documento de identidade, mas com um email diferente (400).";
            return 400;
         }else{
            return $user;
         }
      }


      $user = User::where('email', $request->email)->first();
      if($user){
         //"Já existe um usuário com este email (401)."
         return 401;
      }


      if ($request->hasFile('foto')) {
         $this->foto = $request->file('foto')->storeAs(
            'public/users',
            $request->documento_de_identidade . '.' . $request->file('foto')->extension()
         );
      }

      $user = User::create([
         'nome' => $request->nome,
         'email' => $request->email,
         'telefone_principal' => $request->telefone_principal,
         'telefone_opcional' => $request->telefone_opcional,
         'foto' => $this->foto,
         'documento_de_identidade' => $request->documento_de_identidade,
         'naturalidade' => $request->naturalidade,
         'provincia' => $request->provincia,
         'data_de_nascimento' => $request->data_de_nascimento,
         'sexo' => $request->sexo,
         'estada_civil' => $request->estada_civil,
         'altura' => $request->altura,
         'residencia' => $request->residencia,
         'nivel_de_acesso_id' => $request->nivel_de_acesso_id,
         'created_by' => Auth::id() ?? null,
      ]);

      return $user;
   }
}
