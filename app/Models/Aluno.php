<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aluno extends Model
{
    use HasFactory;

    protected $fillable = [
        "usuario_id",
        "curso_id",
        "periodo_id",
        "fim_do_curso",
        "created_by",
        "updated_by",
        "deleted_by",
        "updated_at",
        "deleted_at",
    ];
}
