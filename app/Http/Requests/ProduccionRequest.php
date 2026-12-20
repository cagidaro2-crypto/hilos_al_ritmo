<?php

namespace App\Http\Requests;

use App\Enums\EstadoRegistro;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProduccionRequest extends FormRequest
{
    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'diseno_id' => ['required', 'integer', Rule::exists('disenos', 'id')->where('estado', EstadoRegistro::Activo->value)],
            'cantidad' => ['required', 'integer', 'min:1', 'max:10000'],
            'costo_adicional' => ['nullable', 'decimal:0,2', 'min:0', 'max:999999999'],
            'observaciones' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
