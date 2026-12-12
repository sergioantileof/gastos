<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CategoriaGastoRequest extends FormRequest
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
            'descripcion' => ['required', 'string', 'max:40'],
            // Toda categoría depende de un tipo de gasto del mismo usuario.
            'tipo_gasto_id' => ['required', 'integer', Rule::exists('tipo_gastos', 'id')->where('user_id', $this->user()->id)],
            'estado_id' => ['required', 'integer', 'exists:estados,id'],
            'id' => ['sometimes', 'integer'],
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
            'tipo_gasto_id.required' => 'Elige el tipo de gasto al que pertenece la categoría',
            'tipo_gasto_id.exists' => 'El tipo de gasto elegido no existe',
            'user_id.required' => 'El usuario es obligatorio'
        ];
    }
}
