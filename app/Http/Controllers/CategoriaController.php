<?php

namespace App\Http\Controllers;

use App\Enums\ClasificacionMaterial;
use App\Http\Requests\CategoriaRequest;
use App\Models\Categoria;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CategoriaController extends Controller
{
    public function index(): View
    {
        return view('categorias.index', [
            'categorias' => Categoria::withCount('materiales')->orderBy('nombre')->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('categorias.formulario', ['categoria' => new Categoria, 'opciones' => ClasificacionMaterial::opciones()]);
    }

    public function store(CategoriaRequest $request): RedirectResponse
    {
        Categoria::create($request->validated());

        return redirect()->route('categorias.index')->with('exito', 'La categoría se guardó.');
    }

    public function edit(Categoria $categoria): View
    {
        return view('categorias.formulario', ['categoria' => $categoria, 'opciones' => ClasificacionMaterial::opciones()]);
    }

    public function update(CategoriaRequest $request, Categoria $categoria): RedirectResponse
    {
        $categoria->update($request->validated());

        return redirect()->route('categorias.index')->with('exito', 'La categoría se guardó.');
    }

    public function destroy(Categoria $categoria): RedirectResponse
    {
        return $this->eliminarSinUso($categoria, ['materiales'], 'categorias.index');
    }
}
