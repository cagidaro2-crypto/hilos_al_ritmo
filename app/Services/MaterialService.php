<?php

namespace App\Services;

use App\Enums\TipoMovimiento;
use App\Enums\UnidadMedida;
use App\Models\Material;
use App\Models\User;
use App\Support\Consecutivo;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class MaterialService
{
    public function __construct(private InventarioService $inventario, private ConversorUnidades $conversor) {}

    /**
     * Crea el material y, si se indicó, registra su existencia inicial como movimiento.
     *
     * @param  array<string, mixed>  $datos
     */
    public function crear(array $datos, ?string $existencia, ?UnidadMedida $unidad, ?UploadedFile $foto, User $usuario): Material
    {
        return DB::transaction(function () use ($datos, $existencia, $unidad, $foto, $usuario): Material {
            $material = new Material($datos);
            Consecutivo::guardar($material, 'codigo', 'MAT');

            if ($existencia !== null && $unidad !== null && bccomp($existencia, '0', 2) > 0) {
                $this->inventario->mover(
                    $material,
                    TipoMovimiento::Inicial,
                    $this->conversor->aBase($material, $existencia, $unidad),
                    $usuario,
                    $this->conversor->costoBase($material, $material->precio_compra, $material->unidad_compra),
                );
            }

            $this->guardarFoto($material, $foto);

            return $material;
        });
    }

    /**
     * @param  array<string, mixed>  $datos
     */
    public function actualizar(Material $material, array $datos, ?UploadedFile $foto): void
    {
        $material->update($datos);
        $this->guardarFoto($material, $foto);
    }

    private function guardarFoto(Material $material, ?UploadedFile $foto): void
    {
        if ($foto === null) {
            return;
        }

        $anterior = $material->foto;
        $material->update(['foto' => $foto->store('materiales', 'public')]);

        if ($anterior !== null) {
            Storage::disk('public')->delete($anterior);
        }
    }
}
