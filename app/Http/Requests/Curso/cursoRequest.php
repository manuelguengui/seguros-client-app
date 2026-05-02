<?php

namespace App\Http\Requests\Curso;

use Illuminate\Foundation\Http\FormRequest;

class cursoRequest extends FormRequest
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
      "curso"=>["required", "max:155"],
      "inscricao"=>["required", "numeric"],
      "mensalidade"=>["required", "numeric"],
      "duracao"=>["required", "max:10"],
      "imagem"=> ["required", "image", "mimes:jpg,png,jpeg"]

    ];
  }

  public function messages()
  {
    return [
      // "curso.required"=>"Prencha o nome do curso",
      "curso.unique"=>"O curso que tenta cadastrar já existe no sistema",
      "inscricao.required"=>"O valor da inscrição é obrigatório",
      "inscricao.numeric"=>"O valor da inscrição deve ser um número",
      "mensalidade.required"=>"O valor da mensalidade é obrigatório",
      "mensalidade.numeric"=>"O valor da mensalidade deve ser um número",
      "duracao.required"=>"A duração do curso é obrigatória",
      "duracao.max"=>"A duração do curso não pode exceder 10 caracteres",
      "imagem.required"=>"A imagem do curso é obrigatória",
      "imagem.image"=>"A imagem do curso deve ser uma imagem válida",
      "imagem.mimes"=>"A imagem do curso deve ser um dos seguintes formatos: jpg, png, jpeg"
    ];
  }
}
