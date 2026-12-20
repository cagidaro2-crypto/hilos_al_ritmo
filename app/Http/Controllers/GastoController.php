<?php

namespace App\Http\Controllers;

use App\Http\Requests\GastoRequest;
use App\Models\CategoriaGasto;
use App\Models\Gasto;
use App\Support\Periodo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GastoController extends Controller
{
    public function index(Request $request): View
    {
        $gastos = Gasto::with(['categoria', 'usuario'])
            ->when($request->string('buscar')->trim()->value(), fn ($query, $texto) => $query->where('descripcion', 'like', "%{$texto}%"))
            ->when($request->integer('categoria'), fn ($query, $id) => $query->where('categoria_gasto_id', $id))
            ->when(Periodo::fecha($request->query('desde')), fn ($query, $fecha) => $query->whereDate('fecha', '>=', $fecha))
            ->when(Periodo::fecha($request->query('hasta')), fn ($query, $fecha) => $query->whereDate('fecha', '<=', $fecha));

        return view('gastos.index', [
            'total' => $gastos->sum('valor'),
            'gastos' => $gastos->latest('fecha')->latest('id')->paginate(15)->withQueryString(),
            'categorias' => CategoriaGasto::orderBy('nombre')->pluck('nombre', 'id'),
        ]);
    }

    public function create(): View
    {
        return $this->formulario(new Gasto(['fecha' => now()]));
    }

    public function store(GastoRequest $request): RedirectResponse
    {
        Gasto::create([...$request->validated(), 'user_id' => $request->user()->id]);

        return redirect()->route('gastos.index')->with('exito', 'El gasto se guardó.');
    }

    public function edit(Gasto $gasto): View
    {
        return $this->formulario($gasto);
    }

    public function update(GastoRequest $request, Gasto $gasto): RedirectResponse
    {
        $gasto->update($request->validated());

        return redirect()->route('gastos.index')->with('exito', 'El gasto se guardó.');
    }

    public function destroy(Gasto $gasto): RedirectResponse
    {
        return $this->eliminarSinUso($gasto, [], 'gastos.index');
    }

    private function formulario(Gasto $gasto): View
    {
        return view('gastos.formulario', ['gasto' => $gasto, 'categorias' => CategoriaGasto::orderBy('nombre')->pluck('nombre', 'id')]);
    }
}
