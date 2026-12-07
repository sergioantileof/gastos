<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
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

    public function rules()
    {
        return [
            'id' => ['sometimes', 'integer'],
            'descripcion' => ['required', 'string', 'max:255'],
            'estado_id' => ['required', 'integer', 'exists:estados,id'],
            // Los catálogos deben pertenecer al usuario autenticado.
            'tipo_gasto_id' => ['required', 'integer', Rule::exists('tipo_gastos', 'id')->where('user_id', $this->user()->id)],
            'categoria_gasto_id' => ['required', 'integer', Rule::exists('categoria_gastos', 'id')->where('user_id', $this->user()->id)],
            'proveedor_id' => ['required', 'integer', Rule::exists('proveedores', 'id')->where('user_id', $this->user()->id)],
            'medio_pago_id' => ['required', 'integer', Rule::exists('medio_pagos', 'id')->where('user_id', $this->user()->id)],
            // Límite de cuotas: evita que un plazo enorme genere millones de INSERT.
            'plazo' => ['required', 'integer', 'between:0,120'],
            'periodo_inicio' => ['required', 'date'],
            'periodo_termino' => ['required', 'date', 'after_or_equal:periodo_inicio'],
            'dia_vence' => ['required', 'integer', 'between:1,31'],
            'total' => ['required', 'numeric', 'min:0'],
            'fecha' => ['nullable', 'date'],
            'user1_porcentaje' => ['nullable', 'numeric', 'min:0'],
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
            'proveedor_id.required' => 'El proveedor es obligatorio',
            'medio_pago_id.required' => 'El medio de pago es obligatorio',
            'plazo.required' => 'El plazo es obligatorio',
            'periodo_inicio.required' => 'El período de inicio es obligatorio',
            'periodo_termino.required' => 'El periodo de término es obligatorio',
            'dia_vence.required' => 'El día de vencimiento es obligatorio',
            'total.required' => 'El total es obligatorio'
        ];
    }
}
