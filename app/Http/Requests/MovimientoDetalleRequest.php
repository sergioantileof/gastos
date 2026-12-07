<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MovimientoDetalleRequest extends FormRequest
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
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'movimiento_id' => ['required', 'integer'],
            'descripcion' => ['nullable', 'string', 'max:255'],
            'estado_id' => ['required', 'integer', 'exists:estados,id'],
            'plazo' => ['required', 'integer', 'between:1,120'],
            'periodo_inicio' => ['required', 'date'],
            'total' => ['required', 'numeric', 'min:0'],
            'user1_porcentaje' => ['nullable', 'numeric', 'min:0'],
            'user2_porcentaje' => ['nullable', 'numeric', 'min:0'],
            'user3_porcentaje' => ['nullable', 'numeric', 'min:0'],
            'user4_porcentaje' => ['nullable', 'numeric', 'min:0'],
            'user5_porcentaje' => ['nullable', 'numeric', 'min:0'],
        ];
    }
}
