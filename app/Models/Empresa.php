<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Empresa extends Model
{
    use HasFactory;

    protected $fillable = [
        "apolice_id",
        "empresa",
        "endereco",
        "nif",
        "telefone",
        "email",
        "logotipo",
        "password",
        "created_by",
        "updated_by",
        "deleted_by",
        "updated_at",
        "deleted_at",
    ];

    public function sinistros()
    {
        return $this->hasMany(Sinistro::class);
    }
}
