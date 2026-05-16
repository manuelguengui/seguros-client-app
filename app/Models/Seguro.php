<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Seguro extends Model
{
    use HasFactory;

    protected $fillable = [
        "seguro",
        "valor",
        "descricao",
        "created_by",
        "updated_by",
        "deleted_by",
        "updated_at",
        "deleted_at",
    ];

     public function seguro_status()
    {
        return "oi";
        return Carbon::parse($this->data_fim_seguro)->gt(now());
            // return "Activo";

        // return "Vencido";
    }
}
