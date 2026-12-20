<?php

namespace App\Http\Controllers;

use App\Enums\EstadoOperacion;
use App\Enums\EstadoRegistro;
use App\Http\Requests\VentaRequest;
use App\Models\Cliente;
use App\Models\MetodoPago;
use App\Models\ProductoTerminado;
use App\Models\Venta;
use App\Services\VentaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VentaController extends Controller
{
    public function __construct(private VentaService $servicio) {}

    public function index(Request $request): View
    {
        return view('ventas.index', [
            'ventas' => Venta::with(['cliente', 'metodoPago'])->withSum('detalles as manillas', 'cantidad')
                ->when($request->string('buscar')->trim()->value(), fn ($query, $texto) => $query->where(fn ($query) => $query
                    ->where('numero', 'like', "%{$texto}%")
                    ->orWhereHas('cliente', fn ($query) => $query->where('nombre', 'like', "%{$texto}%"))))
                ->when($request->integer('metodo'), fn ($query, $id) => $query->where('metodo_pago_id', $id))
                ->when(EstadoOperacion::tryFrom((string) $request->query('estado')), fn ($query, $estado) => $query->where('estado', $estado))
                ->latest('fecha')->latest('id')
                ->paginate(15)
                ->withQueryString(),
            'metodos' => MetodoPago::orderBy('nombre')->pluck('nombre', 'id'),
        ]);
    }

    public function create(): View
    {
        $productos = ProductoTerminado::with('diseno')->where('estado', EstadoRegistro::Activo)->where('existencia', '>', 0)->get()->sortBy('diseno.nombre');

        return view('ventas.formulario', [
            'clientes' => Cliente::orderBy('nombre')->pluck('nombre', 'id'),
            'metodos' => MetodoPago::where('activo', true)->orderBy('nombre')->pluck('nombre', 'id'),
            'productos' => $productos->mapWithKeys(fn (ProductoTerminado $producto) => [$producto->id => "{$producto->diseno->nombre} ({$producto->existencia} disponibles)"]),
            'valores' => $productos->mapWithKeys(fn (ProductoTerminado $producto) => [$producto->id => ['precio_unitario' => (float) $producto->precio_venta]]),
        ]);
    }

    public function store(VentaRequest $request): RedirectResponse
    {
        $venta = $this->oFallar('detalles', fn () => $this->servicio->registrar(
            $request->safe()->only(['cliente_id', 'metodo_pago_id', 'observaciones']),
            array_values($request->validated('detalles')),
            $request->user(),
        ));

        return redirect()->route('ventas.show', $venta)->with('exito', 'La venta se registró y las manillas salieron del inventario.');
    }

    public function show(Venta $venta): View
    {
        return view('ventas.show', ['venta' => $venta->load(['cliente', 'metodoPago', 'usuario', 'detalles.productoTerminado.diseno'])]);
    }

    public function anular(Request $request, Venta $venta): RedirectResponse
    {
        return $this->intentar(fn () => $this->servicio->anular($venta, $request->user()), 'La venta se anuló y las manillas volvieron al inventario.');
    }
}
