<?php

namespace App\Http\Controllers;

use App\Enums\Reporte;
use App\Services\ReporteService;
use App\Support\LibroExcel;
use App\Support\Periodo;
use App\Support\TablaReporte;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ReporteController extends Controller
{
    private const POR_PAGINA = 25;

    public function __construct(private ReporteService $servicio) {}

    public function index(Request $request): View
    {
        return view('reportes.index', [
            'reportes' => collect(Reporte::cases())->reject(fn (Reporte $reporte): bool => $reporte->exigeGanancias() && $request->user()->cannot('ganancias')),
        ]);
    }

    public function show(Request $request, Reporte $reporte): View
    {
        $tabla = $this->tabla($request, $reporte);
        $pagina = LengthAwarePaginator::resolveCurrentPage();

        return view('reportes.show', [
            'reporte' => $reporte,
            'periodo' => Periodo::desdeFiltro($request),
            'tabla' => $tabla,
            'filas' => (new LengthAwarePaginator(array_slice($tabla->filas, ($pagina - 1) * self::POR_PAGINA, self::POR_PAGINA), count($tabla->filas), self::POR_PAGINA, $pagina, ['path' => $request->url()]))->withQueryString(),
        ]);
    }

    /**
     * Versión para imprimir o guardar como PDF, con todas las filas.
     */
    public function imprimir(Request $request, Reporte $reporte): View
    {
        return view('reportes.imprimir', ['reporte' => $reporte, 'detalle' => $this->detalle($request, $reporte), 'tabla' => $this->tabla($request, $reporte)]);
    }

    public function excel(Request $request, Reporte $reporte): BinaryFileResponse
    {
        $ruta = LibroExcel::crear($reporte->titulo(), $this->detalle($request, $reporte), $this->tabla($request, $reporte));

        return response()->download($ruta, "{$reporte->value}-".now()->format('Y-m-d').'.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend();
    }

    private function tabla(Request $request, Reporte $reporte): TablaReporte
    {
        $verCostos = $request->user()->can('ganancias');
        abort_if($reporte->exigeGanancias() && ! $verCostos, 403);
        $tabla = $this->servicio->generar($reporte, Periodo::desdeFiltro($request));

        return ($verCostos ? $tabla : $tabla->sinPrivadas())->buscar($request->string('buscar')->trim()->value());
    }

    private function detalle(Request $request, Reporte $reporte): string
    {
        return $reporte->usaFechas() ? 'Del '.Periodo::desdeFiltro($request)->texto() : 'Al '.now()->translatedFormat('j M Y');
    }
}
