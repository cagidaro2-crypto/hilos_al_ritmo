<?php

namespace App\Http\Requests;

use App\Enums\UnidadMedida;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class AjusteInventarioRequest extends FormRequest
{
    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'sentido' => ['required', Rule::in(['entrada', 'salida'])],
            'cantidad' => ['required', 'decimal:0,2', 'gt:0', 'max:999999999'],
            'unidad' => ['required', Rule::enum(UnidadMedida::class)],
            'motivo' => ['required', 'string', 'max:255'],
        ];
    }

    /**
     * @return array<int, callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $material = $this->route('material');
                $unidad = UnidadMedida::tryFrom((string) $this->input('unidad'));

                if ($unidad === null) {
                    return;
                }

                if (! in_array($unidad, $material->unidad_base->unidadesPermitidas(), true) || ($unidad === UnidadMedida::Rollo && $material->cm_por_rollo === null)) {
                    $validator->errors()->add('unidad', 'Este material no se puede medir en esa unidad.');
                }
            },
        ];
    }
}
