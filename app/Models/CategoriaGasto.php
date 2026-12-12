<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Segundo nivel: la categoría depende de un tipo de gasto (tipo_gasto_id). */
class CategoriaGasto extends Model
{
    use HasFactory;

    protected $fillable = ['slug', 'descripcion', 'tipo_gasto_id', 'estado_id', 'user_id', 'created_at', 'updated_at'];

    public function tipoGasto(): BelongsTo
    {
        return $this->belongsTo(TipoGasto::class, 'tipo_gasto_id');
    }

    /**
     * Categorías que se pueden usar con un tipo: las de ese tipo y las que
     * aún no tienen tipo asignado (categorías antiguas).
     */
    public function scopeCompatiblesCon(Builder $query, $tipoGastoId): Builder
    {
        return $query->where(fn ($q) => $q->whereNull('tipo_gasto_id')
            ->orWhere('tipo_gasto_id', (int) $tipoGastoId));
    }
}
