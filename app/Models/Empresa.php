<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Sinistro;

class Empresa extends Model
{
    use HasFactory;

     protected $hidden = [
        'password',
        'remember_token',
    ];


    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'senha' => 'hashed',
        ];
    }

    protected $fillable = [
        "apolice_id",
        "empresa",
        "endereco",
        "nif",
        "telefone",
        "email",
        "logo",
        "password",
        "created_by",
        "updated_by",
        "deleted_by",
        "updated_at",
        "deleted_at",
    ];

    public function carregar_foto(){
        return "";
    }

    public function sinistros(){
        return $this->hasMany(Sinistro::class, "empresa_id", "id");
    }

   
}
