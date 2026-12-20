<?php

namespace App\Http\Controllers;

use App\Http\Requests\ClienteRequest;
use App\Models\Cliente;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClienteController extends Controller
{
    public function index(Request $request): View
    {
        return view('clientes.index', [
            'clientes' => Cliente::withCount('ventas')
                ->when($request->string('buscar')->trim()->value(), fn ($query, $texto) => $query->whereAny(['nombre', 'telefono', 'correo'], 'like', "%{$texto}%"))
                ->orderBy('nombre')
                ->paginate(15)
                ->withQueryString(),
        ]);
    }

    public function create(): View
    {
        return view('clientes.formulario', ['cliente' => new Cliente]);
    }

    public function store(ClienteRequest $request): RedirectResponse
    {
        Cliente::create($request->validated());

        return redirect()->route('clientes.index')->with('exito', 'El cliente se guardó.');
    }

    public function show(Cliente $cliente): View
    {
        return view('clientes.show', [
            'cliente' => $cliente,
            'ventas' => $cliente->ventas()->with('metodoPago')->latest('fecha')->paginate(15),
        ]);
    }

    public function edit(Cliente $cliente): View
    {
        return view('clientes.formulario', ['cliente' => $cliente]);
    }

    public function update(ClienteRequest $request, Cliente $cliente): RedirectResponse
    {
        $cliente->update($request->validated());

        return redirect()->route('clientes.index')->with('exito', 'El cliente se guardó.');
    }

    public function destroy(Cliente $cliente): RedirectResponse
    {
        return $this->eliminarSinUso($cliente, ['ventas'], 'clientes.index');
    }
}
