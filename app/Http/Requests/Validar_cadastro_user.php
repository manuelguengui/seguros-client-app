<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class Validar_cadastro_user extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
     
             return [
            "nome"=>["required","min:2", "max:255"],
            "email"=>["required", "email", "max:255"],
            "telefone_principal"=>["max:15"],
            "telefone_opcional"=>["max:15"],
            "documento_de_identidade"=>["required", "max:50"],
            "foto"=>["image"],
            "naturalidade"=>["max:100"],
            "provincia"=>["max:100"],
        
        ];
    }

     public function messages()
    {
         return [
            "nome.required"=> "O campo nome é obrigatório",
            "nome.min"=> "O nome deve ter no mínimo :min caracteres",
            "nome.max" => "O nome deve ter no máximo :max caracteres",

            "email.required"=> "O campo email é obrigatório",
            "email.email"=> "Preencha com um email válido",
            "email.max"=> "O email teve ter no máximo :max caracteres",
            "email.unique"=> "Já existe um usuário com este emal",

            "telefone_principal.max" => "O telefone deve ter no máximo :max caracteres",
            "telefone_opcional" => "O telefone deve ter no máximo :max caracteres",

            "documento_de_identidade.required"=>"Digite o número do documento de identificação",
            "documento_de_identidade.max"=>"O documento teve ter no máximo :max caracteres",
            
            "validatedoc.required"=> "O campo documento é obrigatório",
           
            "foto.image"=> "Carrega uma imagem no formato :image",
            "naturalidade.max"=>"O A naturalidade teve ter no máximo :max caracteres",
            "provincia.max"=>"A província teve ter no máximo :max caracteres",
            "altura.numeric" => "Digite uma altura sem algarismo",
           
        ];
    }
}
