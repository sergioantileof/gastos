<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class IngresoRequest extends FormRequest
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
            'tipo_ingreso_id' => 'required',
            'proveedor_id' => 'required',
            'plazo' => 'required',
            'periodo_inicio' => 'required',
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
            'tipo_ingreso_id.required' => 'El tipo de gasto es obligatorio',
            'proveedor_id.required' => 'El proveedor es obligatorio',
            'plazo.required' => 'El plazo es obligatorio',
            'periodo_inicio.required' => 'El período de inicio es obligatorio',
            'total.required' => 'El total es obligatorio'
        ];
    }
}
