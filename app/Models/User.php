<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    use SoftDeletes;
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nome',
        'email',
        'password',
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



    protected $hidden = [
        'senha',
        'remember_token',
    ];


    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'senha' => 'hashed',
        ];
    }

    public function funcionario()
    {
        return $this->hasOne(Funcionario::class);
    }

    public function carregar_foto()
    {
        return Storage::url($this->foto);
    }

    public function get_alunos(){
        return $this->belongsToMany(Curso::class, "alunos")->withTimestamps();
    }
}
