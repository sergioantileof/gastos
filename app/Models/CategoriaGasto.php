<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CategoriaGasto extends Model
{
    use HasFactory;

    protected $fillable = ['slug', 'descripcion', 'tipo_gasto_id', 'estado_id', 'user_id', 'created_at', 'updated_at'];    
}
