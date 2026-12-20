<?php

namespace App\Services;

use App\Enums\EstadoOperacion;
use App\Models\DetalleVenta;
use App\Models\Gasto;
use App\Models\Venta;
use App\Support\Decimal;
use App\Support\Periodo;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;

/**
 * Ganancia neta = ingresos - costo de lo vendido - gastos operativos.
 * El costo es el que quedó guardado en cada venta. Las compras de materiales no son un gasto aquí,
 * porque ya están dentro del costo de las manillas.
 */
class GananciaService
{
    /**
     * @return array{ventas: int, ingresos: string, costo: string, bruta: string, gastos: string, neta: string}
     */
    public function resumen(?Periodo $periodo = null): array
    {
        $ventas = Venta::where('estado', EstadoOperacion::Confirmada)->when($periodo, fn ($query) => $query->whereBetween('fecha', $periodo->conHora()));
        $ingresos = $this->decimal($ventas->sum('total'));
        $costo = $this->decimal($this->vendido($periodo)->selectRaw('SUM(detalle_ventas.cantidad * detalle_ventas.costo_unitario) AS costo')->value('costo'));
        $gastos = $this->decimal(Gasto::when($periodo, fn ($query) => $query->whereDate('fecha', '>=', $periodo->desde)->whereDate('fecha', '<=', $periodo->hasta))->sum('valor'));
        $bruta = bcsub($ingresos, $costo, 2);

        return [
            'ventas' => $ventas->count(),
            'ingresos' => $ingresos,
            'costo' => $costo,
            'bruta' => $bruta,
            'gastos' => $gastos,
            'neta' => bcsub($bruta, $gastos, 2),
        ];
    }

    /**
     * @return Collection<int, object{nombre: string, codigo: string, cantidad: int, ingresos: string, costo: string, ganancia: string}>
     */
    public function porProducto(?Periodo $periodo = null): Collection
    {
        return $this->vendido($periodo)
            ->join('productos_terminados', 'productos_terminados.id', '=', 'detalle_ventas.producto_terminado_id')
            ->join('disenos', 'disenos.id', '=', 'productos_terminados.diseno_id')
            ->groupBy('disenos.id', 'disenos.nombre', 'disenos.codigo')
            ->selectRaw('disenos.nombre, disenos.codigo, SUM(detalle_ventas.cantidad) AS cantidad, SUM(detalle_ventas.subtotal) AS ingresos, SUM(detalle_ventas.cantidad * detalle_ventas.costo_unitario) AS costo')
            ->orderByDesc('cantidad')
            ->orderBy('disenos.nombre')
            ->get()
            ->map(function (object $fila): object {
                $fila->cantidad = (int) $fila->cantidad;
                $fila->ingresos = $this->decimal($fila->ingresos);
                $fila->costo = $this->decimal($fila->costo);
                $fila->ganancia = bcsub($fila->ingresos, $fila->costo, 2);

                return $fila;
            });
    }

    /**
     * Resultado de cada mes del periodo, del más antiguo al más reciente.
     *
     * @return Collection<int, array<string, int|string>>
     */
    public function porMes(Periodo $periodo): Collection
    {
        $meses = collect();

        for ($mes = $periodo->desde->startOfMonth(); $mes->lte($periodo->hasta); $mes = $mes->addMonth()) {
            $tramo = new Periodo($mes->max($periodo->desde), $mes->endOfMonth()->min($periodo->hasta));
            $meses->push(['mes' => $mes->translatedFormat('M Y'), ...$this->resumen($tramo)]);
        }

        return $meses;
    }

    private function vendido(?Periodo $periodo): Builder
    {
        return DetalleVenta::query()->toBase()
            ->join('ventas', 'ventas.id', '=', 'detalle_ventas.venta_id')
            ->where('ventas.estado', EstadoOperacion::Confirmada->value)
            ->when($periodo, fn ($query) => $query->whereBetween('ventas.fecha', $periodo->conHora()));
    }

    private function decimal(mixed $valor): string
    {
        return Decimal::redondear(is_float($valor) ? number_format($valor, 6, '.', '') : (string) ($valor ?? '0'));
    }
}
