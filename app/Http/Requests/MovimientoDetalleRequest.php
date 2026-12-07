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
            'movimiento_id' => ['required', 'integer'],
            'descripcion' => ['nullable', 'string', 'max:255'],
            'estado_id' => ['required', 'integer', 'exists:estados,id'],
            'plazo' => ['required', 'integer', 'between:1,120'],
            'periodo_inicio' => ['required', 'date'],
            'total' => ['required', 'numeric', 'min:0'],
            'user1_porcentaje' => ['required', 'numeric', 'min:0', 'max:100', \App\Support\Participantes::reglaMaximo100(
                fn () => array_map(fn ($u) => $this->input("user{$u}_porcentaje"), [1 => 1, 2 => 2, 3 => 3, 4 => 4, 5 => 5])
            )],
            'user2_porcentaje' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'user3_porcentaje' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'user4_porcentaje' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'user5_porcentaje' => ['nullable', 'numeric', 'min:0', 'max:100'],
        ];
    }
}
