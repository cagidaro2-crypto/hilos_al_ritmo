<?php

namespace App\Http\Requests;

use App\Enums\EstadoRegistro;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductoRequest extends FormRequest
{
    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'precio_venta' => ['required', 'decimal:0,2', 'min:0', 'max:999999999'],
            'estado' => ['required', Rule::enum(EstadoRegistro::class)],
        ];
    }
}
