<?php

namespace App\Http\Requests\empresa;

use Illuminate\Foundation\Http\FormRequest;

class EmpresaRequest extends FormRequest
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
            "nome"=>["required"],
            "seguro"=>["required", "in:".implode(",", \App\Models\Seguro::pluck("id")->toArray())],
            "nif"=>["required", "unique:empresas,nif,except,id"],
            "email"=>["required", "email", "unique:empresas,email,except,id"],
            "telefone"=>["required", "numeric"],
            "endereco"=>["required"],
            "logotipo"=>["image", "mimes:png,jpg"],
        ];
    }
    public function message():array
    {
        return [
            "nome.required"=>"O campo nome é obrigatório",
            "seguro.required"=>"O campo seguro é obrigatório",
            "seguro.in"=>"O campo seguro deve ser um id válido",
            "nif.required"=>"O campo nif é obrigatório",
            "nif.unique"=>"O campo nif já existe",
            "email.required"=>"O campo email é obrigatório",
            "email.email"=>"O campo email deve ser um email válido",
            "email.unique"=>"O campo email já existe",
            "telefone.required"=>"O campo telefone é obrigatório",
            "telefone.numeric"=>"O campo telefone deve ser um número",
            "endereco.required"=>"O campo endereço é obrigatório",
            "logotipo.image"=>"O campo logotipo deve ser uma imagem",
            "logotipo.mimes"=>"O campo logotipo deve ser do tipo png ou jpg",
        ];
    }
}
