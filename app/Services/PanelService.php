<?php

namespace App\Services;

use App\Enums\EstadoInventario;
use App\Enums\EstadoOperacion;
use App\Enums\UnidadBase;
use App\Models\Compra;
use App\Models\DetalleProduccion;
use App\Models\Diseno;
use App\Models\Material;
use App\Models\MovimientoInventario;
use App\Models\Produccion;
use App\Models\ProductoTerminado;
use App\Models\Venta;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class PanelService
{
    private const MESES = 6;

    public function __construct(private GananciaService $ganancias) {}

    /**
     * @return array<string, int>
     */
    public function materiales(): array
    {
        $agotados = Material::conEstado(EstadoInventario::Agotado)->count();
        $total = Material::count();

        return [
            'total' => $total,
            'disponibles' => $total - $agotados,
            'bajos' => Material::conEstado(EstadoInventario::Bajo)->count(),
            'agotados' => $agotados,
        ];
    }

    /**
     * @return array<string, int>
     */
    public function manillas(): array
    {
        return [
            'disenos' => Diseno::count(),
            'producidas' => (int) Produccion::where('estado', EstadoOperacion::Confirmada)->sum('cantidad'),
            'disponibles' => (int) ProductoTerminado::sum('existencia'),
        ];
    }

    /**
     * @return array<string, int|string>
     */
    public function finanzas(): array
    {
        return $this->ganancias->resumen();
    }

    /**
     * @return array<int, array{etiqueta: string, valor: float}>
     */
    public function ventasPorMes(): array
    {
        return $this->porMes(Venta::query(), 'total');
    }

    /**
     * @return array<int, array{etiqueta: string, valor: float}>
     */
    public function produccionPorMes(): array
    {
        return $this->porMes(Produccion::query(), 'cantidad');
    }

    /**
     * Los cinco hilos más usados, en metros. Los accesorios se cuentan en unidades y no se mezclan aquí.
     *
     * @return array<int, array{etiqueta: string, valor: float}>
     */
    public function hilosMasUsados(): array
    {
        return DetalleProduccion::query()
            ->join('producciones', 'producciones.id', '=', 'detalle_producciones.produccion_id')
            ->join('materiales', 'materiales.id', '=', 'detalle_producciones.material_id')
            ->where('producciones.estado', EstadoOperacion::Confirmada)
            ->where('producciones.fecha', '>=', $this->desde())
            ->where('materiales.unidad_base', UnidadBase::Centimetro)
            ->groupBy('materiales.id', 'materiales.nombre')
            ->orderByDesc('metros')
            ->limit(5)
            ->toBase()
            ->selectRaw('materiales.nombre, SUM(detalle_producciones.cantidad) / 100.0 AS metros')
            ->get()
            ->map(fn (object $fila): array => ['etiqueta' => $fila->nombre, 'valor' => (float) $fila->metros])
            ->all();
    }

    /**
     * @return Collection<int, MovimientoInventario>
     */
    public function movimientosRecientes(): Collection
    {
        return MovimientoInventario::with(['material', 'usuario'])->latest('fecha')->latest('id')->limit(6)->get();
    }

    /**
     * @return Collection<int, Material>
     */
    public function alertas(): Collection
    {
        return Material::whereColumn('existencia', '<=', 'stock_minimo')->orderBy('existencia')->limit(6)->get();
    }

    /**
     * @return array<string, int>
     */
    public function actividadDelMes(): array
    {
        $inicio = now()->startOfMonth();

        return [
            'compras' => Compra::where('estado', EstadoOperacion::Confirmada)->where('fecha', '>=', $inicio->toDateString())->count(),
            'producciones' => Produccion::where('estado', EstadoOperacion::Confirmada)->where('fecha', '>=', $inicio)->count(),
            'ventas' => Venta::where('estado', EstadoOperacion::Confirmada)->where('fecha', '>=', $inicio)->count(),
        ];
    }

    private function desde(): \DateTimeInterface
    {
        return now()->startOfMonth()->subMonths(self::MESES - 1);
    }

    /**
     * @param  Builder<covariant \Illuminate\Database\Eloquent\Model>  $query
     * @return array<int, array{etiqueta: string, valor: float}>
     */
    private function porMes(Builder $query, string $columna): array
    {
        $totales = $query->where('estado', EstadoOperacion::Confirmada)
            ->where('fecha', '>=', $this->desde())
            ->toBase()
            ->selectRaw("SUBSTR(fecha, 1, 7) AS mes, SUM({$columna}) AS total")
            ->groupBy('mes')
            ->pluck('total', 'mes');

        return collect(range(self::MESES - 1, 0))
            ->map(fn (int $atras) => now()->startOfMonth()->subMonths($atras))
            ->map(fn ($mes): array => [
                'etiqueta' => $mes->translatedFormat('M'),
                'valor' => (float) ($totales[$mes->format('Y-m')] ?? 0),
            ])
            ->all();
    }
}
