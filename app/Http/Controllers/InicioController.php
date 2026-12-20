<?php

namespace App\Http\Controllers;

use App\Services\PanelService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InicioController extends Controller
{
    /**
     * Cada bloque se consulta solo si la persona tiene permiso para verlo.
     */
    public function __invoke(Request $request, PanelService $panel): View
    {
        $puede = fn (string $permiso): bool => $request->user()->can($permiso);

        return view('inicio', [
            'materiales' => $puede('materiales') ? $panel->materiales() : null,
            'alertas' => $puede('materiales') ? $panel->alertas() : null,
            'movimientos' => $puede('materiales') ? $panel->movimientosRecientes() : null,
            'manillas' => $puede('productos') ? $panel->manillas() : null,
            'finanzas' => $puede('ganancias') ? $panel->finanzas() : null,
            'ventasPorMes' => $puede('ganancias') ? $panel->ventasPorMes() : null,
            'produccionPorMes' => $puede('produccion') ? $panel->produccionPorMes() : null,
            'hilos' => $puede('produccion') ? $panel->hilosMasUsados() : null,
            'actividad' => $puede('reportes') ? $panel->actividadDelMes() : null,
        ]);
    }
}
