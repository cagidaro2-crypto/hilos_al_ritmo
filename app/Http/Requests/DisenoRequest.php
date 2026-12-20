<?php

namespace App\Http\Requests;

use App\Enums\EstadoRegistro;
use App\Enums\UnidadBase;
use App\Models\Material;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class DisenoRequest extends FormRequest
{
    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:120'],
            'categoria_diseno_id' => ['required', 'integer', Rule::exists('categorias_diseno', 'id')],
            'descripcion' => ['nullable', 'string', 'max:2000'],
            'tecnica' => ['nullable', 'string', 'max:100'],
            'precio_sugerido' => ['required', 'decimal:0,2', 'min:0', 'max:999999999'],
            'estado' => ['required', Rule::enum(EstadoRegistro::class)],
            // Las posiciones permitidas limitan el diseño a 3 fotos.
            'fotos' => ['nullable', 'array:1,2,3'],
            'fotos.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'quitar_fotos' => ['nullable', 'array'],
            'quitar_fotos.*' => ['integer', 'between:1,3'],
            'materiales' => ['required', 'array', 'min:1', 'max:60'],
            'materiales.*.material_id' => ['required', 'integer', Rule::exists('materiales', 'id')],
            'materiales.*.cantidad' => ['required', 'integer', 'min:1', 'max:5000'],
            'materiales.*.medida' => ['nullable', 'decimal:0,2', 'gt:0', 'max:999999'],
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

                $hilos = Material::where('unidad_base', UnidadBase::Centimetro)->pluck('id')->flip();

                foreach ($this->input('materiales') as $indice => $linea) {
                    if (isset($hilos[$linea['material_id']]) && blank($linea['medida'] ?? null)) {
                        $validator->errors()->add("materiales.{$indice}.medida", 'Indica cuántos centímetros mide cada hebra.');
                    }
                }
            },
        ];
    }

    /**
     * Materiales en el orden en que aparecen en el formulario. Las piezas siempre miden 1.
     *
     * @return array<int, array{material_id: int, cantidad: int, medida: string|null}>
     */
    public function materiales(): array
    {
        $hilos = Material::where('unidad_base', UnidadBase::Centimetro)->pluck('id')->flip();

        return collect(array_keys($this->input('materiales')))
            ->map(fn (int|string $indice): array => $this->validated("materiales.{$indice}"))
            ->map(fn (array $linea): array => [...$linea, 'medida' => isset($hilos[$linea['material_id']]) ? $linea['medida'] : '1'])
            ->all();
    }
}
