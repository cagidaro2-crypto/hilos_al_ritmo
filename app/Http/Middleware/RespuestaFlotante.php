<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RespuestaFlotante
{
    public const CABECERA = 'X-Formulario-Flotante';

    /**
     * Cuando el envío viene de una ventana flotante, entrega la dirección de destino como dato.
     * Así el navegador la abre después y el aviso de "se guardó" no se pierde.
     *
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $respuesta = $next($request);

        if ($request->hasHeader(self::CABECERA) && ! $request->isMethod('GET') && $respuesta instanceof RedirectResponse) {
            return response()->json(['destino' => $respuesta->getTargetUrl()]);
        }

        return $respuesta;
    }
}
