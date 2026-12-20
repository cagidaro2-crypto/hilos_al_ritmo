<?php

namespace App\Http\Controllers;

use App\Enums\TipoMovimiento;
use App\Http\Requests\AjusteProductoRequest;
use App\Http\Requests\ProductoRequest;
use App\Models\ProductoTerminado;
use App\Services\DisenoService;
use App\Services\ProductoService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductoController extends Controller
{
    public function index(Request $request): View
    {
        return view('productos.index', [
            'productos' => ProductoTerminado::with(['diseno.fotos', 'diseno.categoria'])
                ->when($request->string('buscar')->trim()->value(), fn ($query, $texto) => $query->where(fn ($query) => $query
                    ->where('codigo', 'like', "%{$texto}%")
                    ->orWhereHas('diseno', fn ($query) => $query->where('nombre', 'like', "%{$texto}%"))))
                ->when($request->query('existencia') === 'con', fn ($query) => $query->where('existencia', '>', 0))
                ->when($request->query('existencia') === 'sin', fn ($query) => $query->where('existencia', 0))
                ->orderByDesc('existencia')->latest('id')
                ->paginate(12)
                ->withQueryString(),
        ]);
    }

    public function show(ProductoTerminado $producto): View
    {
        return view('productos.show', [
            'producto' => $producto->load(['diseno.fotos', 'diseno.categoria']),
            'movimientos' => $producto->movimientos()->with('usuario')->latest('fecha')->latest('id')->paginate(15),
        ]);
    }

    public function edit(ProductoTerminado $producto): View
    {
        return view('productos.formulario', ['producto' => $producto->load('diseno')]);
    }

    public function update(ProductoRequest $request, ProductoTerminado $producto): RedirectResponse
    {
        $producto->update($request->validated());

        return redirect()->route('productos.show', $producto)->with('exito', 'Los cambios se guardaron.');
    }

    /**
     * Corrige conteos, registra daños o ingresa manillas hechas antes de usar el sistema.
     */
    public function ajustar(AjusteProductoRequest $request, ProductoTerminado $producto, ProductoService $servicio, DisenoService $disenos): RedirectResponse
    {
        $entra = $request->validated('sentido') === 'entrada';
        $cantidad = (int) $request->validated('cantidad') * ($entra ? 1 : -1);
        // Sin un costo real todavía, la entrada usa el costo estimado de los materiales.
        $costo = $entra && bccomp($producto->costo_promedio, '0', 6) === 0 ? $disenos->costoEstimado($producto->diseno) : null;

        $this->oFallar('cantidad', fn () => $servicio->mover($producto, TipoMovimiento::Ajuste, $cantidad, $request->user(), $costo, observaciones: $request->validated('motivo')));

        return redirect()->route('productos.show', $producto)->with('exito', 'El ajuste se registró.');
    }
}
