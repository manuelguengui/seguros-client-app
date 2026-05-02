<?php

namespace App\Http\Requests\Login;

use Illuminate\Foundation\Http\FormRequest;

class loginRequest extends FormRequest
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
            "email"=>["required", "email"],
            "password"=>["required"],
        ];
    }

    public function messages(): array
    {
        return [
            "email.required"=> "Preencha o campo de email",
            "email.email"=> "Ditite um email válido",
            "password"=> "Preencha o campo da palavra-passe",
        ];
    }
}
