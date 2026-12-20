<?php

namespace App\Support;

use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

/**
 * Rango de fechas de un filtro. Sin fechas válidas abarca desde el primer día del mes hasta hoy.
 */
final readonly class Periodo
{
    public function __construct(public CarbonImmutable $desde, public CarbonImmutable $hasta) {}

    public static function desdeFiltro(Request $request): self
    {
        $desde = self::fecha($request->query('desde')) ?? CarbonImmutable::now()->startOfMonth();
        $hasta = self::fecha($request->query('hasta')) ?? CarbonImmutable::now();

        return $desde->lte($hasta) ? new self($desde->startOfDay(), $hasta->endOfDay()) : new self($hasta->startOfDay(), $desde->endOfDay());
    }

    /**
     * Límites para columnas con fecha y hora.
     *
     * @return array{string, string}
     */
    public function conHora(): array
    {
        return [$this->desde->toDateTimeString(), $this->hasta->toDateTimeString()];
    }

    public function texto(): string
    {
        return $this->desde->translatedFormat('j M Y').' al '.$this->hasta->translatedFormat('j M Y');
    }

    /**
     * La fecha de un filtro, o null si no es válida.
     */
    public static function fecha(mixed $valor): ?CarbonImmutable
    {
        return Validator::make(['fecha' => $valor], ['fecha' => ['required', 'date_format:Y-m-d']])->passes() ? CarbonImmutable::parse($valor) : null;
    }
}
