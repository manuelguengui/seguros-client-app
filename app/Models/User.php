<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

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
        'name',
        'email',
        'tel',
        'tel_secondary',
        'photo',
        'password',
        "doc_ident",
        "doc_identPDF",
        "access_level_id",
        "doc_validate",
        "naturalness",
        "province",
        "born",
        "gendle",
        "marrystate",
        "height",
        "location",
        "created_by",
        "updated_by",
        "deleted_by",
        "updated_at",
        "deleted_at",
    ];

    

    protected $hidden = [
        'password',
        'remember_token',
    ];

    
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }



    public function course(){
        return $this->hasMany(Course_user::class);
    }

    public function access_level(){
        return $this->belongsTo(Access_level::class);
    }


}
