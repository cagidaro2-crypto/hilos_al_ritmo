<?php

namespace App\Http\Controllers;

use App\Exceptions\OperacionInvalida;
use Closure;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;

abstract class Controller
{
    /**
     * Elimina un registro solo si nada depende de él.
     *
     * @param  array<int, string>  $relaciones
     */
    protected function eliminarSinUso(Model $modelo, array $relaciones, string $ruta): RedirectResponse
    {
        foreach ($relaciones as $relacion) {
            if ($modelo->{$relacion}()->exists()) {
                return back()->with('error', 'No se puede eliminar porque tiene registros asociados.');
            }
        }

        $modelo->delete();

        return redirect()->route($ruta)->with('exito', 'El registro se eliminó.');
    }

    /**
     * Ejecuta la operación de un formulario. Si una regla del negocio la impide, el motivo aparece en ese campo.
     *
     * @template T
     *
     * @param  Closure(): T  $operacion
     * @return T
     */
    protected function oFallar(string $campo, Closure $operacion): mixed
    {
        try {
            return $operacion();
        } catch (OperacionInvalida $excepcion) {
            throw ValidationException::withMessages([$campo => $excepcion->getMessage()]);
        }
    }

    /**
     * Ejecuta la operación de un botón y vuelve a la página con el resultado.
     */
    protected function intentar(Closure $operacion, string $exito): RedirectResponse
    {
        try {
            $operacion();
        } catch (OperacionInvalida $excepcion) {
            return back()->with('error', $excepcion->getMessage());
        }

        return back()->with('exito', $exito);
    }
}
