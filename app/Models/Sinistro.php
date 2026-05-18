<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Imagem_sinistro;

class Sinistro extends Model
{
    use HasFactory;

    protected $fillable = [
        "sinistro",
        "empresa_id",
        "data",
        "descricao",
        "deleted_at",
        "updated_at",
        "created_by",
        "updated_by",
        "deleted_by",
    ];

   public function sinistro_imagens(){
        return $this->hasMany(Imagem_sinistro::class);
    }
}
