<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SignupValidation extends FormRequest
{
    
    public function rules(): array
    {
        return [
            "name"=>["required","min:2", "max:255"],
            "email"=>["required", "email", "max:255", "unique:users,email"],
            "tel"=>["max:15"],
            "tel_secondary"=>["max:15"],
            "doc"=>["required", "max:50", "unique:users,doc_ident"],
            "validatedoc"=>["required"],
            "photo"=>["image"],
            "naturalness"=>["max:100"],
            "province"=>["max:100"],
            // "height"=>["lt:field"],
        ];
    }

    public function messages()
    {
         return [
            "name.required"=> "O campo nome é obrigatório",
            "name.min"=> "O :name deve ter no mínimo :min caracteres",
            "name.max" => "O :name deve ter no máximo :max caracteres",

            "email.required"=> "O campo email é obrigatório",
            "email.email"=> "Preencha com um email válido",
            "email.max"=> "O email teve ter no máximo :max caracteres",
            "email.unique"=> "Já existe um usuário com este emal",

            "tel.max" => "O telefone deve ter no máximo :max caracteres",
            "tel_secondary" => "O telefone deve ter no máximo :max caracteres",

            "doc.required"=>"O campo documento é obrigatório",
            "doc.max"=>"O documento teve ter no máximo :max caracteres",
            
            "validatedoc.required"=> "O campo documento é obrigatório",
           
            "photo.image"=> "Carrega uma imagem no formato :image",
            "naturalness.max"=>"O A naturalidade teve ter no máximo :max caracteres",
            "province.max"=>"A província teve ter no máximo :max caracteres",
            "heigh.numeric" => "Digite uma altura sem algarismo",
            // "height.max" => "Pessoas normais não têm esta altura",
        ];
    }
}
