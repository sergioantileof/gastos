<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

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
            'descripcion' => 'required',
            'estado_id' => 'required',
            'user_id' => 'required',
            'tipo_gasto_id' => 'required',
            'categoria_gasto_id' => 'required',
            'proveedor_id' => 'required',
            'medio_pago_id' => 'required',
            'plazo' => 'required',
            'periodo_inicio' => 'required',
            'periodo_termino' => 'required',
            'dia_vence' => 'required',
            'total' => 'required'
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
