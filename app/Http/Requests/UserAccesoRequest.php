<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserAccesoRequest extends FormRequest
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
            'user_invitado_id' => 'required|email',
            'campo' => 'required',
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
            'user_invitado_id.required' => 'El email del invitado es obligatorio',
            'user_invitado_id.email' => 'El email no es válido',
            'campo.required' => 'El nivel de usuario es obligatorio',
            'estado_id.required' => 'El estado es obligatorio',
            'user_id.required' => 'El usuario es obligatorio'
        ];
    }
}
