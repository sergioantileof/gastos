<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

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
            'descripcion' => 'required',
            'estado_id' => 'required',
            'user_id' => 'required'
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
            'user_id.required' => 'El usuario es obligatorio'
        ];
    }
}
