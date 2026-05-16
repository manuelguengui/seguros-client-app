<?php

namespace App\Http\Requests\user;

use Illuminate\Foundation\Http\FormRequest;
use Override;

class UserRequest extends FormRequest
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
            "nome" => ["required", "max:255"],
            "email" => ["required", "max:255", "unique:users,email,except,id"],
            "perfil" => ["required", "in:".implode(",",config("UserTable.PERFIL"))],


            // "tel" => ["required", "max:15"],
            // "tel_op" => ["max:15"],
            // "sexo" => ["required", "max:10", "in:".implode(",",config("UserTable.SEXO"))],
            // "doc" => ["required", "max:15", "in:".implode(",",config("UserTable.DOC_IDENTFICACAO"))],
            // "doc_num" => ["required", "max:50"],
            // "data_nascimento" => ["required", "date"],
            // "user" => ["required", "max:50", "in:".implode(",",config("UserTable.USUARIO"))],
            // "foto" => ["image", "in:jpg,png,jpeg"],
            // "residencia" => ["required", "max:255"],
        ];
    }

    public function messages()
    {
        
        

        return [
            "nome.required" => "Digite o nome do ",
            "nome.max" => "O nome teve ter no máximo :max",

            "email.required" => "Digite o email do usuário",
            "email.max" => "O email teve ter no máximo :max",

            "perfil.required" => "selecione o perfil do usuário",
            "perfil.in" => "perfil inválido",


            // "tel.required" => "Digite o Telefone do usuário",
            // "tel.max" => "O telefone teve ter no máximo :max",
            // "tel_op.max" => "O telefone teve ter no máximo :max",

            // "user.required" => "Seleecione usuário",
            // "user.max" => "Usuário teve ter no máximo :max",
            // "user.in" => "Usuário invalido",

            // "sexo.required" => "Selecione sexo",
            // "sexo.max" => "Sexo teve ter no máximo :max",
            // "sexo.in" => "O Periodo de ser: ". implode(",", config("UserTable.SEXO")),

            // "doc.required" => "Selecione documento",
            // "doc.max" => "Doc teve ter no máximo :max",
            // "doc.in" => "Doc de ser: ".implode(",", config("UserTable.DOC_IDENTFICACAO")),

            // "doc_num.required" => "Preencha o n° do documento",
            // "doc_num.max" => "N° do documento teve ter no máximo :max",

            // "data_nascimento.required" => "Selecione data de nascimento",
            // "data_nascimento.date" => "Deve ser uma data",

            // "foto.image" => "Seleciona uma foto no formato :image",
            // "foto.in" => "Seleciona foto no formato: jpg, png, jpeg",

            // "residencia.required" => "Digite residencia",
            // "residencia.max" => "Residência teve ter no máximo max",
        ];
    }
}
