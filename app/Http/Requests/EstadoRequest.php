<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EstadoRequest extends FormRequest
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
            'id' => ['sometimes', 'integer'],
            'descripcion' => ['required', 'string', 'max:255'],
        ];
    }

    public function attributes(){

        return [];
    }

    public function messages()
    {
        return [
            'descripcion.required' => 'la descripción es obligatoria'
        ];
    }
}
