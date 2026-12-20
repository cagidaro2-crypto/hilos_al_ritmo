<?php

namespace App\Http\Requests;

use App\Enums\UnidadMedida;
use App\Models\Material;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class CompraRequest extends FormRequest
{
    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'proveedor_id' => ['required', 'integer', Rule::exists('proveedores', 'id')],
            'fecha' => ['required', 'date_format:Y-m-d', 'before_or_equal:today'],
            'observaciones' => ['nullable', 'string', 'max:2000'],
            'accion' => ['required', Rule::in(['borrador', 'confirmar'])],
            'detalles' => ['required', 'array', 'min:1', 'max:100'],
            'detalles.*.material_id' => ['required', 'integer', Rule::exists('materiales', 'id')],
            'detalles.*.cantidad' => ['required', 'decimal:0,2', 'gt:0', 'max:9999999'],
            'detalles.*.unidad' => ['required', Rule::enum(UnidadMedida::class)],
            'detalles.*.precio_unitario' => ['required', 'decimal:0,2', 'min:0', 'max:999999999'],
        ];
    }

    /**
     * @return array<int, callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $materiales = Material::findMany(array_column($this->input('detalles'), 'material_id'))->keyBy('id');

                foreach ($this->input('detalles') as $indice => $detalle) {
                    $material = $materiales[$detalle['material_id']];
                    $unidad = UnidadMedida::from($detalle['unidad']);

                    if (! in_array($unidad, $material->unidad_base->unidadesPermitidas(), true)) {
                        $validator->errors()->add("detalles.{$indice}.unidad", "{$material->nombre} no se compra en esa unidad.");
                    } elseif ($unidad === UnidadMedida::Rollo && $material->cm_por_rollo === null) {
                        $validator->errors()->add("detalles.{$indice}.unidad", 'Edita el material e indica cuántos centímetros trae el rollo.');
                    }
                }
            },
        ];
    }
}
