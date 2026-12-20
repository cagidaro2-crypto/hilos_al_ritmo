<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProveedorRequest;
use App\Models\Proveedor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProveedorController extends Controller
{
    public function index(Request $request): View
    {
        return view('proveedores.index', [
            'proveedores' => Proveedor::withCount('materiales')
                ->when($request->string('buscar')->trim()->value(), fn ($query, $texto) => $query->whereAny(['nombre', 'empresa', 'telefono'], 'like', "%{$texto}%"))
                ->orderBy('nombre')
                ->paginate(15)
                ->withQueryString(),
        ]);
    }

    public function create(): View
    {
        return view('proveedores.formulario', ['proveedor' => new Proveedor]);
    }

    public function store(ProveedorRequest $request): RedirectResponse
    {
        Proveedor::create($request->validated());

        return redirect()->route('proveedores.index')->with('exito', 'El proveedor se guardó.');
    }

    public function show(Proveedor $proveedor): View
    {
        return view('proveedores.show', [
            'proveedor' => $proveedor,
            'materiales' => $proveedor->materiales()->orderBy('nombre')->get(),
            'compras' => $proveedor->compras()->latest('fecha')->limit(20)->get(),
        ]);
    }

    public function edit(Proveedor $proveedor): View
    {
        return view('proveedores.formulario', ['proveedor' => $proveedor]);
    }

    public function update(ProveedorRequest $request, Proveedor $proveedor): RedirectResponse
    {
        $proveedor->update($request->validated());

        return redirect()->route('proveedores.index')->with('exito', 'El proveedor se guardó.');
    }

    public function destroy(Proveedor $proveedor): RedirectResponse
    {
        return $this->eliminarSinUso($proveedor, ['materiales', 'compras'], 'proveedores.index');
    }
}
