<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Agendamento extends Model
{
    use HasFactory;

    protected $fillable = [
        "data",
        "empresa_id",
        "user_id",
        "status",
        "created_by",
        "updated_by",
        "deleted_by",
        "updated_at",
        "deleted_at",
        "finished_at",
    ];
}
