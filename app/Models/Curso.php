<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Curso extends Model
{
    use HasFactory;

    public function get_curso_periodo(): BelongsToMany{
        return $this->belongsToMany(Periodo::class)->withTimestamps();
    }
}
