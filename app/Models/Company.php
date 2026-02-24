<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    protected $table = "Companies";
    protected $fillable = [
        'compay',
        'email',
        'tel',
        'tel_secondary',
        "logo",
        "nif",
        "updated_at",
        "deleted_at",
        "created_by",
        "updated_by",
        "deleted_by"
    ];

    

}
