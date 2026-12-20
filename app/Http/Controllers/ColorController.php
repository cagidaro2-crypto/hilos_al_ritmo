<?php

namespace App\Http\Controllers;

use App\Http\Requests\ColorRequest;
use App\Models\Color;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ColorController extends Controller
{
    public function index(): View
    {
        return view('colores.index', [
            'colores' => Color::withCount('materiales')->orderBy('nombre')->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('colores.formulario', ['color' => new Color]);
    }

    public function store(ColorRequest $request): RedirectResponse
    {
        Color::create($request->validated());

        return redirect()->route('colores.index')->with('exito', 'El color se guardó.');
    }

    public function edit(Color $color): View
    {
        return view('colores.formulario', ['color' => $color]);
    }

    public function update(ColorRequest $request, Color $color): RedirectResponse
    {
        $color->update($request->validated());

        return redirect()->route('colores.index')->with('exito', 'El color se guardó.');
    }

    public function destroy(Color $color): RedirectResponse
    {
        return $this->eliminarSinUso($color, ['materiales'], 'colores.index');
    }
}
