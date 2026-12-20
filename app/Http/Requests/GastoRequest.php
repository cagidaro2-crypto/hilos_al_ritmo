<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GastoRequest extends FormRequest
{
    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'categoria_gasto_id' => ['required', 'integer', Rule::exists('categorias_gasto', 'id')],
            'descripcion' => ['required', 'string', 'max:255'],
            'valor' => ['required', 'decimal:0,2', 'gt:0', 'max:999999999'],
            'fecha' => ['required', 'date_format:Y-m-d', 'before_or_equal:today'],
            'observaciones' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
