<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Support\CategoriasPorTipo;
use Illuminate\Validation\Rule;

class MovimientoRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */

    public function authorize()
    {
        return true;
    }

    /**
     * Acepta períodos en formato AAAA-MM (input type="month") y los guarda
     * como el primer día del mes.
     */
    protected function prepareForValidation(): void
    {
        foreach (['periodo_inicio', 'periodo_termino'] as $campo) {
            $valor = $this->input($campo);
            if (is_string($valor) && preg_match('/^\d{4}-\d{2}$/', $valor)) {
                $this->merge([$campo => $valor . '-01']);
            }
        }
    }

    public function rules()
    {
        $reglas = self::reglas($this->user()->id, $this->input('tipo_gasto_id')) + ['id' => ['sometimes', 'integer']];

        // Al editar (hay id) el formulario no trae el reparto: no es obligatorio.
        if ($this->filled('id')) {
            $reglas['user1_porcentaje'] = ['nullable', 'numeric', 'min:0'];
        }

        return $reglas;
    }

    /**
     * Reglas compartidas con el componente Livewire de copia.
     * $tipoGastoId: tipo elegido; la categoría debe pertenecer a ese tipo.
     */
    public static function reglas(int $userId, $tipoGastoId = null): array
    {
        $delUsuario = fn (string $tabla) => Rule::exists($tabla, 'id')->where('user_id', $userId);

        return [
            'descripcion' => ['required', 'string', 'max:70'],
            'estado_id' => ['required', 'integer', 'exists:estados,id'],
            // Los catálogos deben pertenecer al usuario autenticado.
            'tipo_gasto_id' => ['required', 'integer', $delUsuario('tipo_gastos')],
            // La categoría depende del tipo de gasto (o aún no tiene tipo).
            'categoria_gasto_id' => ['required', 'integer', CategoriasPorTipo::regla($userId, $tipoGastoId)],
            'proveedor_id' => ['required', 'integer', $delUsuario('proveedores')],
            'medio_pago_id' => ['required', 'integer', $delUsuario('medio_pagos')],
            // Límite de cuotas: evita que un plazo enorme genere millones de INSERT.
            'plazo' => ['required', 'integer', 'between:0,120'],
            'periodo_inicio' => ['required', 'date'],
            // Vacío = indefinido (la columna admite NULL).
            'periodo_termino' => ['nullable', 'date', 'after_or_equal:periodo_inicio'],
            'dia_vence' => ['required', 'integer', 'between:1,31'],
            'total' => ['required', 'numeric', 'min:0'],
            'fecha' => ['nullable', 'date'],
            // user1 es NOT NULL en movimiento_detalles.
            'user1_porcentaje' => ['required', 'numeric', 'min:0'],
            'user2_porcentaje' => ['nullable', 'numeric', 'min:0'],
            'user3_porcentaje' => ['nullable', 'numeric', 'min:0'],
            'user4_porcentaje' => ['nullable', 'numeric', 'min:0'],
            'user5_porcentaje' => ['nullable', 'numeric', 'min:0'],
        ];
    }

    public function attributes(){

        return [];
    }

    public function messages()
    {
        return [
            'descripcion.required' => 'La descripción es obligatoria',
            'estado_id.required' => 'El estado es obligatorio',
            'user_id.required' => 'El usuario es obligatorio',
            'tipo_gasto_id.required' => 'El tipo de gasto es obligatorio',
            'categoria_gasto_id.required' => 'La categoría del gasto es obligatoria',
            'categoria_gasto_id.exists' => CategoriasPorTipo::MENSAJE,
            'proveedor_id.required' => 'El proveedor es obligatorio',
            'medio_pago_id.required' => 'El medio de pago es obligatorio',
            'plazo.required' => 'El plazo es obligatorio',
            'periodo_inicio.required' => 'El período de inicio es obligatorio',
                        'dia_vence.required' => 'El día de vencimiento es obligatorio',
            'total.required' => 'El total es obligatorio',
            'user1_porcentaje.required' => 'El porcentaje del usuario principal es obligatorio'
        ];
    }
}
