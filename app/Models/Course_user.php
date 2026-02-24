<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use PhpParser\Node\Expr\FuncCall;

class Course_user extends Model
{
    protected $table = "course_user";
     protected $fillable = [
        "course_id",
        "user_id",
        "shift",
        "date",
        "description",
        "payment_method",
        "updated_at",
        "deleted_at",
        "created_by",
        "updated_by",
        "deleted_by"
    ];


    public function signup_user_to_course(){
        return $this->belongsToMany(User::class, Course::class);
    }
}
