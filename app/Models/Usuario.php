<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Usuario extends Model
{
    use HasFactory;

     protected $hidden = [
       
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
        ];
    }

     protected $fillable = [
        'nome',
        'email',
        'telefone_principal',
        'telefone_opcional',
        'foto',
        'senha',
        "documento_de_identidade",
        "naturalidade",
        "provincia",
        "data_de_nascimento",
        "estada_civil",
        "altura",
        "residencio",
        "nivel_de_acesso_id",
        "created_by",
        "updated_by",
        "deleted_by",
        "updated_at",
        "deleted_at",
    ];


    public function funcionario(){
        return $this->hasOne(Funcionario::class);
    }
}
