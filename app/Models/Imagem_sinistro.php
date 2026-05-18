<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Imagem_sinistro extends Model
{
    use HasFactory;
      protected $fillable = [
        "imagem",
        "sinistro_id",
    ];
}
