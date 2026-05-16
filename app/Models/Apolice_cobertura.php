<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Apolice_cobertura extends Model
{
    use HasFactory;

    protected $fillable = [
        "apolice_id",
        "cobertura_id",
        "created_by",
        "updated_by",
        "deleted_by",
        "updated_at",
        "deleted_at",
    ];
}
