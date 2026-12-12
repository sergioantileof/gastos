<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Primer nivel de clasificación de un gasto. Cada tipo agrupa categorías. */
class TipoGasto extends Model
{
    use HasFactory;

    protected $fillable = ['slug', 'descripcion', 'estado_id', 'user_id', 'created_at', 'updated_at'];

    public function categorias(): HasMany
    {
        return $this->hasMany(CategoriaGasto::class, 'tipo_gasto_id');
    }
}
