<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SaldoRequest extends FormRequest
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
            'fecha' => ['required', 'date'],
            'descripcion' => ['required', 'string', 'max:255'],
            'institucion_id' => ['required', 'integer', 'exists:instituciones,id'],
            'estado_id' => ['required', 'integer', 'exists:estados,id'],
            'monto' => ['required', 'numeric'],
        ];
    }

    public function attributes(){

        return [];
    }

    public function messages()
    {
        return [
            'fecha.required' => 'La fecha es obligatoria',
            'descripcion.required' => 'La descripción es obligatoria',
            'institucion_id.required' => 'La institución es obligatoria',
            'user_id.required' => 'El usuario es obligatorio',
            'estado_id.required' => 'El estado es obligatorio',
            'monto.required' => 'El monto es obligatorio'
        ];
    }
}
