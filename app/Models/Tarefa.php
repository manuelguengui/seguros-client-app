<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tarefa extends Model
{
    use HasFactory;

    protected $fillable = [
        "tarefa",
        "cliente",
        "cliente_tel",
        "data_entrega",
        "descricao",
        "updated_at",
        "deleted_at",
        "created_by",
        "updated_by",
        "deleted_by",
    
    ];
}
