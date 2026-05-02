<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Curso extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        "curso",
        "preco",
        "inscricao",
        "imagem",
        "mensalidade",
        'duracao',
        "status",
        'descricao',
        "updated_at",
        "deleted_at",
        "created_by",
        "updated_by",
        "deleted_by",

    ];

    public function get_curso_img(){
        if($this->imagem){
            return asset("curso/" . $this->imagem);
        }
    }

    public function matriculas(): HasMany{
        return $this->hasMany(Matricula::class);
    }
}
