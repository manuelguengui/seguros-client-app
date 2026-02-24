<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Access_level extends Model
{
    

    public function user(){
        return $this->hasMany(User::class);
    }
}
