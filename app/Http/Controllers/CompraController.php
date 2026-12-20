<?php

namespace App\Http\Controllers;

use App\Enums\EstadoOperacion;
use App\Enums\UnidadMedida;
use App\Http\Requests\CompraRequest;
use App\Models\Compra;
use App\Models\Material;
use App\Models\Proveedor;
use App\Services\CompraService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CompraController extends Controller
{
    public function __construct(private CompraService $servicio) {}

    public function index(Request $request): View
    {
        return view('compras.index', [
            'compras' => Compra::with('proveedor')->withCount('detalles')
                ->when($request->string('buscar')->trim()->value(), fn ($query, $texto) => $query->where(fn ($query) => $query
                    ->where('numero', 'like', "%{$texto}%")
                    ->orWhereHas('proveedor', fn ($query) => $query->where('nombre', 'like', "%{$texto}%"))))
                ->when(EstadoOperacion::tryFrom((string) $request->query('estado')), fn ($query, $estado) => $query->where('estado', $estado))
                ->latest('fecha')->latest('id')
                ->paginate(15)
                ->withQueryString(),
        ]);
    }

    public function create(): View
    {
        return $this->formulario(new Compra(['fecha' => now()]));
    }

    public function store(CompraRequest $request): RedirectResponse
    {
        return $this->guardar($request, new Compra);
    }

    public function show(Compra $compra): View
    {
        return view('compras.show', ['compra' => $compra->load(['proveedor', 'usuario', 'detalles.material'])]);
    }

    public function edit(Compra $compra): View
    {
        abort_unless($compra->estado === EstadoOperacion::Borrador, 403, 'Solo se puede editar una compra en borrador.');

        return $this->formulario($compra->load('detalles'));
    }

    public function update(CompraRequest $request, Compra $compra): RedirectResponse
    {
        return $this->guardar($request, $compra);
    }

    public function destroy(Compra $compra): RedirectResponse
    {
        if ($compra->estado !== EstadoOperacion::Borrador) {
            return back()->with('error', 'Una compra confirmada no se elimina: se anula para conservar su historial.');
        }

        $compra->delete();

        return redirect()->route('compras.index')->with('exito', 'El borrador se eliminó.');
    }

    public function confirmar(Request $request, Compra $compra): RedirectResponse
    {
        return $this->intentar(fn () => $this->servicio->confirmar($compra, $request->user()), 'La compra se confirmó y el material entró al inventario.');
    }

    public function anular(Request $request, Compra $compra): RedirectResponse
    {
        return $this->intentar(fn () => $this->servicio->anular($compra, $request->user()), 'La compra se anuló y el material salió del inventario.');
    }

    private function guardar(CompraRequest $request, Compra $compra): RedirectResponse
    {
        $confirmar = $request->validated('accion') === 'confirmar';
        $compra = $this->oFallar('detalles', fn () => $this->servicio->guardar(
            $compra,
            $request->safe()->only(['proveedor_id', 'fecha', 'observaciones']),
            array_values($request->validated('detalles')),
            $confirmar,
            $request->user(),
        ));

        return redirect()->route('compras.show', $compra)
            ->with('exito', $confirmar ? 'La compra se confirmó y el material entró al inventario.' : 'El borrador se guardó. El inventario cambia cuando lo confirmes.');
    }

    private function formulario(Compra $compra): View
    {
        $materiales = Material::orderBy('nombre')->get();

        return view('compras.formulario', [
            'compra' => $compra,
            'proveedores' => Proveedor::orderBy('nombre')->pluck('nombre', 'id'),
            'materiales' => $materiales->mapWithKeys(fn (Material $material) => [$material->id => "{$material->nombre} ({$material->codigo})"]),
            'valores' => $materiales->mapWithKeys(fn (Material $material) => [$material->id => ['unidad' => $material->unidad_compra->value, 'precio_unitario' => (float) $material->precio_compra]]),
            'unidades' => UnidadMedida::opciones(),
        ]);
    }
}
