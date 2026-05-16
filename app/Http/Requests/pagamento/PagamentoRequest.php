<?php

namespace App\Http\Requests\pagamento;

use App\Models\Empresa;
use Illuminate\Foundation\Http\FormRequest;
use App\Models\Pagamento_seguro;
use App\Models\Seguro;

class PagamentoRequest extends FormRequest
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
            "empresa"=>["required", "in:".implode(",",(Empresa::pluck("empresa")->toArray()))],
            "seguro"=>["required", "in:".implode(",",(Seguro::pluck("seguro")->toArray()))],
            "data_inicio"=>["required", "date"],
            "data_fim"=>["required", "date"],
        ];
    }

    public function message():array
    {
        return [
            "empresa.required"=>"O campo empresa é obrigatório",
            "empresa.in"=>"O campo empresa deve ser um id válido",
            "seguro.required"=>"O campo seguro é obrigatório",
            "seguro.in"=>"O campo seguro deve ser um id válido",
            "data_inicio.required"=>"O campo data de início é obrigatório",
            "data_inicio.date"=>"O campo data de início deve ser uma data válida",
            "data_fim.required"=>"O campo data de fim é obrigatório",
            "data_fim.date"=>"O campo data de fim deve ser uma data válida",
        ];
    }
}
