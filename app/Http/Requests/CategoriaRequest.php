<?php

namespace App\Http\Requests;

use App\Enums\ClasificacionMaterial;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CategoriaRequest extends FormRequest
{
    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:100', Rule::unique('categorias')->ignore($this->route('categoria'))],
            'clasificacion' => ['required', Rule::enum(ClasificacionMaterial::class)],
            'descripcion' => ['nullable', 'string', 'max:255'],
        ];
    }
}
