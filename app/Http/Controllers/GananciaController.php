<?php

namespace App\Http\Controllers;

use App\Services\GananciaService;
use App\Support\Periodo;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GananciaController extends Controller
{
    public function __invoke(Request $request, GananciaService $servicio): View
    {
        $periodo = Periodo::desdeFiltro($request);

        return view('ganancias.index', [
            'periodo' => $periodo,
            'resumen' => $servicio->resumen($periodo),
            'productos' => $servicio->porProducto($periodo),
        ]);
    }
}
