<?php

namespace App\Http\Requests\tarefa;

use Illuminate\Foundation\Http\FormRequest;
use Override;

class TarefaRequest extends FormRequest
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
            "tarefa"=>["required", "max:255"],
            "cliente"=>["required", "max:255"],
            "telefone"=>["required", "max:15"],
            "data_entrega"=>["date"],
            
        ];
    }

   
    public function messages()
    {
        return [
            "tarefa.required" => "Digite a tarefa",
            "cliente.required" => "Digite o nome do cliente",
            "telefone.required" => "Digite telefone do cliente",

            "tarefa.max" => "Tarefa deve ter no máximo :max",
            "cliente.max" => "Nome deve ter no máximo :max",
            "telefone.max" => "telefone deve ter no máximo :max",
           
            "data_entrega.date" => "Digite uma data válida",
        ];
    }
}
