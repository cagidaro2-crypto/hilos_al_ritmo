<?php

namespace App\Services;

use App\Enums\UnidadBase;
use App\Models\Diseno;
use App\Models\Material;
use App\Models\ProductoTerminado;
use App\Support\Consecutivo;
use App\Support\Decimal;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class DisenoService
{
    public function __construct(private ConversorUnidades $conversor) {}

    /**
     * @param  array<string, mixed>  $datos
     * @param  array<int, array{material_id: int, cantidad: int, medida?: string|null}>  $materiales  En el orden del diseño
     * @param  array<int, UploadedFile>  $fotos  Por posición, de 1 a 3
     * @param  array<int, int>  $quitar  Posiciones de las fotos que se retiran
     */
    public function guardar(Diseno $diseno, array $datos, array $materiales, array $fotos, array $quitar = []): Diseno
    {
        return DB::transaction(function () use ($diseno, $datos, $materiales, $fotos, $quitar): Diseno {
            if ($diseno->exists) {
                $diseno->update($datos);
            } else {
                Consecutivo::guardar($diseno->fill($datos), 'codigo', 'DIS');
                $producto = new ProductoTerminado(['diseno_id' => $diseno->id, 'precio_venta' => $diseno->precio_sugerido]);
                Consecutivo::guardar($producto, 'codigo', 'PRO');
            }

            $diseno->materiales()->delete();

            foreach ($materiales as $indice => $material) {
                $diseno->materiales()->create([
                    'material_id' => $material['material_id'],
                    'orden' => $indice + 1,
                    'cantidad' => $material['cantidad'],
                    'medida' => $material['medida'] ?? '1',
                ]);
            }

            $this->guardarFotos($diseno, $fotos, $quitar);

            return $diseno;
        });
    }

    /**
     * Costo de los materiales de una manilla.
     *
     * @param  iterable<int, array{Material, string}>  $consumos  Material y cantidad en unidad base
     */
    public function costo(iterable $consumos): string
    {
        $total = '0';

        foreach ($consumos as [$material, $cantidad]) {
            $total = bcadd($total, bcmul($cantidad, $this->costoBase($material), 8), 8);
        }

        return Decimal::redondear($total);
    }

    public function costoEstimado(Diseno $diseno): string
    {
        return $this->costo($diseno->materiales->map(fn ($linea): array => [$linea->material, $linea->consumoPorManilla()]));
    }

    /**
     * Elimina el diseño solo si nunca se produjo ni tuvo existencias.
     */
    public function eliminar(Diseno $diseno): bool
    {
        $producto = $diseno->productoTerminado;

        if ($diseno->producciones()->exists() || $producto?->movimientos()->exists() || $producto?->detallesVenta()->exists()) {
            return false;
        }

        $rutas = $diseno->fotos->pluck('ruta')->all();

        DB::transaction(function () use ($diseno, $producto): void {
            $producto?->delete();
            $diseno->delete();
        });

        Storage::disk('public')->delete($rutas);

        return true;
    }

    /**
     * El promedio real o, si el material aún no ha entrado al inventario, su precio de compra.
     */
    private function costoBase(Material $material): string
    {
        if (bccomp($material->costo_promedio, '0', 6) > 0 || ($material->unidad_base === UnidadBase::Centimetro && $material->unidad_compra->value === 'rollo' && $material->cm_por_rollo === null)) {
            return $material->costo_promedio;
        }

        return $this->conversor->costoBase($material, $material->precio_compra, $material->unidad_compra);
    }

    /**
     * @param  array<int, UploadedFile>  $fotos
     * @param  array<int, int>  $quitar
     */
    private function guardarFotos(Diseno $diseno, array $fotos, array $quitar): void
    {
        $anteriores = $diseno->fotos()->whereIn('orden', [...array_keys($fotos), ...$quitar])->get();
        $diseno->fotos()->whereKey($anteriores->modelKeys())->delete();

        foreach ($fotos as $orden => $foto) {
            $diseno->fotos()->create(['orden' => $orden, 'ruta' => $foto->store('disenos', 'public')]);
        }

        DB::afterCommit(fn () => Storage::disk('public')->delete($anteriores->pluck('ruta')->all()));
    }
}
