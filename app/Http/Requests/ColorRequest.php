<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ColorRequest extends FormRequest
{
    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:60', Rule::unique('colores')->ignore($this->route('color'))],
            'codigo_hex' => ['required', 'regex:/^#[0-9a-f]{6}$/i'],
        ];
    }
}
