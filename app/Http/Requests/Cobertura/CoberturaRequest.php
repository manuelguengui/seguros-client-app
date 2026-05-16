<?php

namespace App\Http\Requests\Cobertura;

use Illuminate\Foundation\Http\FormRequest;

class CoberturaRequest extends FormRequest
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
            "cobertura"=>["required", "max:255"],
            "valor"=>["required", "numeric"],
            "descricao"=>["required"],
        ];
    }

    public function message():array
    {
        return [
            "cobertura.required"=>"O campo cobertura é obrigatório",
            "cobertura.max"=>"O campo cobertura deve conter no máximo 255 caracteres",
            "valor.required"=>"O campo valor é obrigatório",
            "valor.numeric"=>"O campo valor deve ser um número",
            "descricao.required"=>"O campo descrição é obrigatório",
        ];
    }
}
