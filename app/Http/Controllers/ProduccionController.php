<?php

namespace App\Http\Controllers;

use App\Enums\EstadoRegistro;
use App\Http\Requests\ProduccionRequest;
use App\Models\Diseno;
use App\Models\Produccion;
use App\Services\ProduccionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProduccionController extends Controller
{
    public function __construct(private ProduccionService $servicio) {}

    public function index(Request $request): View
    {
        return view('producciones.index', [
            'producciones' => Produccion::with(['diseno', 'usuario'])
                ->when($request->string('buscar')->trim()->value(), fn ($query, $texto) => $query->where(fn ($query) => $query
                    ->where('numero', 'like', "%{$texto}%")
                    ->orWhereHas('diseno', fn ($query) => $query->where('nombre', 'like', "%{$texto}%"))))
                ->latest('fecha')->latest('id')
                ->paginate(15)
                ->withQueryString(),
        ]);
    }

    public function create(Request $request): View
    {
        return view('producciones.formulario', [
            'disenos' => Diseno::where('estado', EstadoRegistro::Activo)->has('materiales')->orderBy('nombre')->get()
                ->mapWithKeys(fn (Diseno $diseno) => [$diseno->id => "{$diseno->nombre} ({$diseno->codigo})"]),
            'elegido' => $request->integer('diseno') ?: null,
        ]);
    }

    /**
     * Muestra qué materiales se gastarían y cuáles faltan, antes de confirmar.
     */
    public function calculo(Request $request): View
    {
        $diseno = Diseno::find($request->integer('diseno_id'));
        $cantidad = $request->integer('cantidad');
        $valido = $diseno !== null && $cantidad >= 1 && $cantidad <= 10000;

        return view('producciones.calculo', ['lineas' => $valido ? $this->servicio->calcular($diseno, $cantidad) : null, 'cantidad' => $cantidad]);
    }

    public function store(ProduccionRequest $request): RedirectResponse
    {
        $produccion = $this->oFallar('cantidad', fn () => $this->servicio->registrar(
            Diseno::findOrFail($request->validated('diseno_id')),
            (int) $request->validated('cantidad'),
            (string) ($request->validated('costo_adicional') ?? '0'),
            $request->validated('observaciones'),
            $request->user(),
        ));

        return redirect()->route('producciones.show', $produccion)->with('exito', 'La producción se registró. Los materiales se descontaron y las manillas entraron a productos terminados.');
    }

    public function show(Produccion $produccion): View
    {
        return view('producciones.show', ['produccion' => $produccion->load(['diseno.productoTerminado', 'usuario', 'detalles.material'])]);
    }

    public function anular(Request $request, Produccion $produccion): RedirectResponse
    {
        return $this->intentar(fn () => $this->servicio->anular($produccion, $request->user()), 'La producción se anuló y los materiales volvieron al inventario.');
    }
}
