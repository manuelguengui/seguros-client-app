<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Formador_Curso extends Model
{
    use HasFactory;

       protected $fillable = [
        "user_id",
        "curso_id",
        "periodo",
        "created_by",
        "updated_by",
        "deleted_by",
        "updated_at",
        "deleted_at",
    ];
}
