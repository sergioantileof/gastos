<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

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

    /** Acepta el período como AAAA-MM (input type="month"). */
    protected function prepareForValidation(): void
    {
        $valor = $this->input('periodo_inicio');
        if (is_string($valor) && preg_match('/^\d{4}-\d{2}$/', $valor)) {
            $this->merge(['periodo_inicio' => $valor . '-01']);
        }
    }

    public function rules()
    {
        return [
            'id' => ['sometimes', 'integer'],
            'descripcion' => ['required', 'string', 'max:255'],
            'estado_id' => ['required', 'integer', 'exists:estados,id'],
            'tipo_ingreso_id' => ['required', 'integer', Rule::exists('tipo_ingresos', 'id')->where('user_id', $this->user()->id)],
            'proveedor_id' => ['required', 'integer', Rule::exists('proveedores', 'id')->where('user_id', $this->user()->id)],
            // El plazo solo se usa al crear (genera una fila por mes); al editar no aplica.
            'plazo' => ['required_without:id', 'nullable', 'integer', 'between:0,120'],
            'periodo_inicio' => ['required', 'date'],
            'total' => ['required', 'numeric', 'min:0'],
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
