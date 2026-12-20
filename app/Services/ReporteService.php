<?php

namespace App\Services;

use App\Enums\EstadoInventario;
use App\Enums\EstadoOperacion;
use App\Enums\Reporte;
use App\Models\Compra;
use App\Models\DetalleProduccion;
use App\Models\Gasto;
use App\Models\Material;
use App\Models\MovimientoInventario;
use App\Models\Produccion;
use App\Models\ProductoTerminado;
use App\Models\Venta;
use App\Support\Decimal;
use App\Support\Periodo;
use App\Support\TablaReporte;
use Illuminate\Support\Collection;

class ReporteService
{
    private const TOPE_GRAFICA = 8;

    public function __construct(private GananciaService $ganancias) {}

    public function generar(Reporte $reporte, Periodo $periodo): TablaReporte
    {
        return match ($reporte) {
            Reporte::Inventario => $this->inventario(null),
            Reporte::StockBajo => $this->inventario(EstadoInventario::Bajo),
            Reporte::Agotados => $this->inventario(EstadoInventario::Agotado),
            Reporte::Movimientos => $this->movimientos($periodo),
            Reporte::Consumo => $this->consumo($periodo),
            Reporte::Produccion => $this->produccion($periodo),
            Reporte::Terminados => $this->terminados(),
            Reporte::Compras => $this->compras($periodo),
            Reporte::Ventas => $this->ventas($periodo),
            Reporte::MasVendidos => $this->masVendidos($periodo),
            Reporte::Clientes => $this->clientes($periodo),
            Reporte::Gastos => $this->gastos($periodo),
            Reporte::Costos => $this->costos($periodo),
            Reporte::Ganancias => $this->ganancias($periodo),
        };
    }

    private function inventario(?EstadoInventario $estado): TablaReporte
    {
        $materiales = Material::with(['categoria', 'color'])->when($estado, fn ($query) => $query->conEstado($estado))->orderBy('nombre')->get();

        return new TablaReporte(
            [$this->texto('Código'), $this->texto('Material'), $this->texto('Categoría'), $this->texto('Color'), $this->numero('Existencia'), $this->numero('Mínimo'), $this->texto('Unidad'), $this->texto('Estado'), $this->dinero('Valor', privada: true)],
            $materiales->map(fn (Material $material): array => [
                $material->codigo, $material->nombre, $material->categoria->nombre, $material->color?->nombre, $material->existencia, $material->stock_minimo, $material->unidad_base->value,
                $material->estadoInventario()->etiqueta(), Decimal::multiplicar($material->existencia, $material->costo_promedio),
            ])->all(),
        );
    }

    private function movimientos(Periodo $periodo): TablaReporte
    {
        $movimientos = MovimientoInventario::with(['material', 'usuario'])->whereBetween('fecha', $periodo->conHora())->orderBy('fecha')->orderBy('id')->get();

        return new TablaReporte(
            [$this->texto('Fecha'), $this->texto('Material'), $this->texto('Movimiento'), $this->numero('Entrada'), $this->numero('Salida'), $this->numero('Quedó'), $this->texto('Unidad'), $this->texto('Detalle'), $this->texto('Responsable')],
            $movimientos->map(fn (MovimientoInventario $movimiento): array => [
                $movimiento->fecha->format('Y-m-d H:i'), $movimiento->material->nombre, $movimiento->tipo->etiqueta(),
                $movimiento->cantidad > 0 ? $movimiento->cantidad : null, $movimiento->cantidad < 0 ? ltrim($movimiento->cantidad, '-') : null,
                $movimiento->saldo_nuevo, $movimiento->material->unidad_base->value, $movimiento->observaciones, $movimiento->usuario?->name ?? 'Sistema',
            ])->all(),
        );
    }

    private function consumo(Periodo $periodo): TablaReporte
    {
        $filas = DetalleProduccion::with('material')
            ->whereHas('produccion', fn ($query) => $query->where('estado', EstadoOperacion::Confirmada)->whereBetween('fecha', $periodo->conHora()))
            ->get()
            ->groupBy('material_id')
            ->map(fn (Collection $grupo): array => ['material' => $grupo->first()->material, 'cantidad' => $this->sumar($grupo, 'cantidad'), 'costo' => $this->sumar($grupo, 'subtotal')])
            ->sortByDesc(fn (array $fila): float => (float) $fila['cantidad']);

        return new TablaReporte(
            [$this->texto('Código'), $this->texto('Material'), $this->numero('Consumo'), $this->texto('Unidad'), $this->dinero('Costo', privada: true)],
            $filas->map(fn (array $fila): array => [$fila['material']->codigo, $fila['material']->nombre, $fila['cantidad'], $fila['material']->unidad_base->value, $fila['costo']])->values()->all(),
            [
                'titulo' => 'Hilos más usados',
                'unidad' => 'm',
                'horizontal' => true,
                'datos' => $filas->filter(fn (array $fila): bool => $fila['material']->unidad_base->value === 'cm')->take(self::TOPE_GRAFICA)
                    ->map(fn (array $fila): array => ['etiqueta' => $fila['material']->nombre, 'valor' => (float) $fila['cantidad'] / 100])->values()->all(),
            ],
        );
    }

    private function produccion(Periodo $periodo): TablaReporte
    {
        $producciones = $this->producciones($periodo);

        return new TablaReporte(
            [$this->texto('Número'), $this->texto('Fecha'), $this->texto('Diseño'), $this->numero('Manillas', total: true), $this->texto('Responsable'), $this->dinero('Costo total', privada: true)],
            $producciones->map(fn (Produccion $produccion): array => [
                $produccion->numero, $produccion->fecha->format('Y-m-d'), $produccion->diseno->nombre, $produccion->cantidad, $produccion->usuario->name,
                bcadd($produccion->costo_materiales, $produccion->costo_adicional, 2),
            ])->all(),
            $this->barras('Manillas por diseño', $producciones->groupBy('diseno.nombre')->map(fn (Collection $grupo) => $grupo->sum('cantidad'))),
        );
    }

    private function terminados(): TablaReporte
    {
        $productos = ProductoTerminado::with('diseno.categoria')->get()->sortBy('diseno.nombre');

        return new TablaReporte(
            [$this->texto('Código'), $this->texto('Manilla'), $this->texto('Categoría'), $this->numero('Disponibles', total: true), $this->dinero('Precio'), $this->dinero('Valor de venta', total: true), $this->dinero('Costo', privada: true)],
            $productos->map(fn (ProductoTerminado $producto): array => [
                $producto->codigo, $producto->diseno->nombre, $producto->diseno->categoria->nombre, $producto->existencia, $producto->precio_venta,
                bcmul($producto->precio_venta, (string) $producto->existencia, 2), Decimal::multiplicar($producto->costo_promedio, (string) $producto->existencia),
            ])->values()->all(),
        );
    }

    private function compras(Periodo $periodo): TablaReporte
    {
        $compras = Compra::with('proveedor')->where('estado', EstadoOperacion::Confirmada)
            ->whereDate('fecha', '>=', $periodo->desde)->whereDate('fecha', '<=', $periodo->hasta)->orderBy('fecha')->orderBy('id')->get();

        return new TablaReporte(
            [$this->texto('Número'), $this->texto('Fecha'), $this->texto('Proveedor'), $this->dinero('Total', total: true)],
            $compras->map(fn (Compra $compra): array => [$compra->numero, $compra->fecha->format('Y-m-d'), $compra->proveedor->nombre, $compra->total])->all(),
            $this->barras('Compras por proveedor', $compras->groupBy('proveedor.nombre')->map(fn (Collection $grupo) => $this->sumar($grupo, 'total')), 'dinero'),
        );
    }

    private function ventas(Periodo $periodo): TablaReporte
    {
        $ventas = Venta::with(['cliente', 'metodoPago'])->withSum('detalles as manillas', 'cantidad')->where('estado', EstadoOperacion::Confirmada)
            ->whereBetween('fecha', $periodo->conHora())->orderBy('fecha')->orderBy('id')->get();

        return new TablaReporte(
            [$this->texto('Número'), $this->texto('Fecha'), $this->texto('Cliente'), $this->texto('Pago'), $this->numero('Manillas', total: true), $this->dinero('Subtotal', total: true), $this->dinero('Descuento', total: true), $this->dinero('Total', total: true)],
            $ventas->map(fn (Venta $venta): array => [$venta->numero, $venta->fecha->format('Y-m-d'), $venta->cliente->nombre, $venta->metodoPago->nombre, (int) $venta->manillas, $venta->subtotal, $venta->descuento, $venta->total])->all(),
            $this->barras('Ventas por método de pago', $ventas->groupBy('metodoPago.nombre')->map(fn (Collection $grupo) => $this->sumar($grupo, 'total')), 'dinero'),
        );
    }

    private function masVendidos(Periodo $periodo): TablaReporte
    {
        $productos = $this->ganancias->porProducto($periodo);

        return new TablaReporte(
            [$this->texto('Código'), $this->texto('Diseño'), $this->numero('Vendidas', total: true), $this->dinero('Ingresos', total: true), $this->dinero('Ganancia bruta', total: true, privada: true)],
            $productos->map(fn (object $fila): array => [$fila->codigo, $fila->nombre, $fila->cantidad, $fila->ingresos, $fila->ganancia])->all(),
            $this->barras('Manillas vendidas', $productos->pluck('cantidad', 'nombre')),
        );
    }

    private function clientes(Periodo $periodo): TablaReporte
    {
        $clientes = Venta::with('cliente')->where('estado', EstadoOperacion::Confirmada)->whereBetween('fecha', $periodo->conHora())->get()
            ->groupBy('cliente_id')
            ->map(fn (Collection $ventas): array => [$ventas->first()->cliente->nombre, $ventas->first()->cliente->telefono, $ventas->count(), $this->sumar($ventas, 'total'), $ventas->max('fecha')->format('Y-m-d')])
            ->sortByDesc(fn (array $fila): float => (float) $fila[3])
            ->values();

        return new TablaReporte(
            [$this->texto('Cliente'), $this->texto('Teléfono'), $this->numero('Compras', total: true), $this->dinero('Total', total: true), $this->texto('Última compra')],
            $clientes->all(),
            $this->barras('Clientes que más compran', $clientes->pluck(3, 0), 'dinero'),
        );
    }

    private function gastos(Periodo $periodo): TablaReporte
    {
        $gastos = Gasto::with(['categoria', 'usuario'])->whereDate('fecha', '>=', $periodo->desde)->whereDate('fecha', '<=', $periodo->hasta)->orderBy('fecha')->orderBy('id')->get();

        return new TablaReporte(
            [$this->texto('Fecha'), $this->texto('Descripción'), $this->texto('Categoría'), $this->texto('Responsable'), $this->dinero('Valor', total: true)],
            $gastos->map(fn (Gasto $gasto): array => [$gasto->fecha->format('Y-m-d'), $gasto->descripcion, $gasto->categoria->nombre, $gasto->usuario->name, $gasto->valor])->all(),
            $this->barras('Gastos por categoría', $gastos->groupBy('categoria.nombre')->map(fn (Collection $grupo) => $this->sumar($grupo, 'valor')), 'dinero'),
        );
    }

    private function costos(Periodo $periodo): TablaReporte
    {
        $disenos = $this->producciones($periodo)->groupBy('diseno_id')->map(function (Collection $grupo): array {
            $manillas = $grupo->sum('cantidad');
            $materiales = $this->sumar($grupo, 'costo_materiales');
            $adicional = $this->sumar($grupo, 'costo_adicional');
            $total = bcadd($materiales, $adicional, 2);

            return [$grupo->first()->diseno->nombre, $manillas, $materiales, $adicional, $total, Decimal::dividir($total, (string) $manillas)];
        })->values();

        return new TablaReporte(
            [$this->texto('Diseño'), $this->numero('Manillas', total: true), $this->dinero('Materiales', total: true), $this->dinero('Adicional', total: true), $this->dinero('Total', total: true), $this->dinero('Por manilla')],
            $disenos->all(),
            $this->barras('Costo promedio por manilla', $disenos->pluck(5, 0), 'dinero'),
        );
    }

    private function ganancias(Periodo $periodo): TablaReporte
    {
        $meses = $this->ganancias->porMes($periodo);

        return new TablaReporte(
            [$this->texto('Mes'), $this->numero('Ventas', total: true), $this->dinero('Ingresos', total: true), $this->dinero('Costo de lo vendido', total: true), $this->dinero('Gastos', total: true), $this->dinero('Ganancia neta', total: true)],
            $meses->map(fn (array $mes): array => [$mes['mes'], $mes['ventas'], $mes['ingresos'], $mes['costo'], $mes['gastos'], $mes['neta']])->all(),
        );
    }

    /**
     * @return Collection<int, Produccion>
     */
    private function producciones(Periodo $periodo): Collection
    {
        return Produccion::with(['diseno', 'usuario'])->where('estado', EstadoOperacion::Confirmada)->whereBetween('fecha', $periodo->conHora())->orderBy('fecha')->orderBy('id')->get();
    }

    /**
     * @param  Collection<int, mixed>  $registros
     */
    private function sumar(Collection $registros, string $campo): string
    {
        return $registros->reduce(fn (string $suma, $registro): string => bcadd($suma, $registro->{$campo}, 2), '0.00');
    }

    /**
     * @param  Collection<string, mixed>  $valores
     * @return array<string, mixed>
     */
    private function barras(string $titulo, Collection $valores, string $formato = 'numero'): array
    {
        return [
            'titulo' => $titulo,
            'formato' => $formato,
            'horizontal' => true,
            'datos' => $valores->map(fn ($valor, $etiqueta): array => ['etiqueta' => (string) $etiqueta, 'valor' => (float) $valor])->sortByDesc('valor')->take(self::TOPE_GRAFICA)->values()->all(),
        ];
    }

    /**
     * @return array{etiqueta: string, tipo: string}
     */
    private function texto(string $etiqueta): array
    {
        return ['etiqueta' => $etiqueta, 'tipo' => 'texto'];
    }

    /**
     * @return array{etiqueta: string, tipo: string, total: bool}
     */
    private function numero(string $etiqueta, bool $total = false): array
    {
        return ['etiqueta' => $etiqueta, 'tipo' => 'numero', 'total' => $total];
    }

    /**
     * @return array{etiqueta: string, tipo: string, total: bool, privada: bool}
     */
    private function dinero(string $etiqueta, bool $total = false, bool $privada = false): array
    {
        return ['etiqueta' => $etiqueta, 'tipo' => 'dinero', 'total' => $total || $privada, 'privada' => $privada];
    }
}
