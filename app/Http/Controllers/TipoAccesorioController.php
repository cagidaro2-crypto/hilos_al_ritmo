<?php

namespace App\Http\Controllers;

use App\Http\Requests\TipoAccesorioRequest;
use App\Models\TipoAccesorio;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TipoAccesorioController extends Controller
{
    public function index(): View
    {
        return view('tipos-accesorio.index', [
            'tipos' => TipoAccesorio::withCount('materiales')->orderBy('nombre')->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('tipos-accesorio.formulario', ['tipo' => new TipoAccesorio]);
    }

    public function store(TipoAccesorioRequest $request): RedirectResponse
    {
        TipoAccesorio::create($request->validated());

        return redirect()->route('tipos-accesorio.index')->with('exito', 'El tipo de accesorio se guardó.');
    }

    public function edit(TipoAccesorio $tipo): View
    {
        return view('tipos-accesorio.formulario', ['tipo' => $tipo]);
    }

    public function update(TipoAccesorioRequest $request, TipoAccesorio $tipo): RedirectResponse
    {
        $tipo->update($request->validated());

        return redirect()->route('tipos-accesorio.index')->with('exito', 'El tipo de accesorio se guardó.');
    }

    public function destroy(TipoAccesorio $tipo): RedirectResponse
    {
        return $this->eliminarSinUso($tipo, ['materiales'], 'tipos-accesorio.index');
    }
}
