<?php

namespace App\Http\Requests;

use App\Enums\UnidadBase;
use App\Enums\UnidadMedida;
use App\Models\Material;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class MaterialRequest extends FormRequest
{
    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $cantidad = ['decimal:0,2', 'min:0', 'max:999999999'];

        return [
            'nombre' => ['required', 'string', 'max:120'],
            'categoria_id' => ['required', 'integer', Rule::exists('categorias', 'id')],
            'color_id' => ['nullable', 'integer', Rule::exists('colores', 'id')],
            'tipo_accesorio_id' => ['nullable', 'integer', Rule::exists('tipos_accesorio', 'id')],
            'proveedor_id' => ['nullable', 'integer', Rule::exists('proveedores', 'id')],
            'descripcion' => ['nullable', 'string', 'max:2000'],
            'unidad_base' => ['required', Rule::enum(UnidadBase::class)],
            'cm_por_rollo' => ['nullable', 'decimal:0,2', 'gt:0', 'max:999999999'],
            'stock_minimo' => ['required', ...$cantidad],
            'precio_compra' => ['required', ...$cantidad],
            'unidad_compra' => ['required', Rule::enum(UnidadMedida::class)],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'existencia_inicial' => [Rule::excludeIf($this->route('material') !== null), 'nullable', ...$cantidad],
            'unidad_inicial' => [Rule::excludeIf($this->route('material') !== null), 'nullable', 'required_with:existencia_inicial', Rule::enum(UnidadMedida::class)],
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

                $base = UnidadBase::from($this->input('unidad_base'));

                foreach (['unidad_compra', 'unidad_inicial'] as $campo) {
                    $unidad = UnidadMedida::tryFrom((string) $this->input($campo));

                    if ($unidad === null) {
                        continue;
                    }

                    if (! in_array($unidad, $base->unidadesPermitidas(), true)) {
                        $validator->errors()->add($campo, 'Esa unidad no corresponde a la forma en que se controla el material.');
                    } elseif ($unidad === UnidadMedida::Rollo && ! $this->filled('cm_por_rollo')) {
                        $validator->errors()->add('cm_por_rollo', 'Indica cuántos centímetros trae un rollo.');
                    }
                }

                $material = $this->route('material');

                if ($material instanceof Material && $material->unidad_base !== $base && ($material->movimientos()->exists() || $material->disenos()->exists())) {
                    $validator->errors()->add('unidad_base', 'No se puede cambiar porque el material ya tiene historial.');
                }
            },
        ];
    }
}
