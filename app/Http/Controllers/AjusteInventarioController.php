<?php

namespace App\Http\Controllers;

use App\Enums\TipoMovimiento;
use App\Enums\UnidadMedida;
use App\Http\Requests\AjusteInventarioRequest;
use App\Models\Material;
use App\Services\ConversorUnidades;
use App\Services\InventarioService;
use Illuminate\Http\RedirectResponse;

class AjusteInventarioController extends Controller
{
    public function store(AjusteInventarioRequest $request, Material $material, InventarioService $inventario, ConversorUnidades $conversor): RedirectResponse
    {
        $cantidad = $conversor->aBase($material, (string) $request->validated('cantidad'), UnidadMedida::from($request->validated('unidad')));

        if ($request->validated('sentido') === 'salida') {
            $cantidad = bcmul($cantidad, '-1', 2);
        }

        $this->oFallar('cantidad', fn () => $inventario->mover($material, TipoMovimiento::Ajuste, $cantidad, $request->user(), observaciones: $request->validated('motivo')));

        return redirect()->route('materiales.show', $material)->with('exito', 'El ajuste se registró.');
    }
}
