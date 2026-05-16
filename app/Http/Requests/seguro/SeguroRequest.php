<?php

namespace App\Http\Requests\seguro;

use Illuminate\Foundation\Http\FormRequest;

class SeguroRequest extends FormRequest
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
            "seguro"=>["required", "max:255"],
            "valor"=>["required", "numeric"],
            
        ];
    }
    public function message():array
    {
        return [
            "seguro.required"=>"O campo seguro é obrigatório",
            "seguro.max"=>"O campo seguro deve conter no máximo 255 caracteres",
            "valor.required"=>"O campo valor é obrigatório",
            "valor.numeric"=>"O campo valor deve ser um número",
        ];
    }
}
