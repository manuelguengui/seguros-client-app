<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Pagamento_seguro extends Model
{
    use HasFactory;

    protected $fillable = [
        "seguro_id",
        "empresa_id",
        "fim_data_seguro",
        "inicio_data_seguro",
        "created_by",
        "updated_by",
        "deleted_by",
        "updated_at",
        "deleted_at",
    ];
}
