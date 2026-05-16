<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Apolice extends Model
{
    use HasFactory;

    protected $fillable = [
        "numero",
        "valor",
        "status",
        "created_by",
        "updated_by",
        "deleted_by",
        "updated_at",
        "deleted_at",
        "finished_at",
    ];
}
