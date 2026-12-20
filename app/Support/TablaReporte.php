<?php

namespace App\Support;

/**
 * Resultado de un reporte, listo para la pantalla, la impresión o Excel.
 */
final class TablaReporte
{
    /**
     * @param  array<int, array{etiqueta: string, tipo: string, total?: bool, privada?: bool}>  $columnas  El tipo es texto, numero o dinero
     * @param  array<int, array<int, string|int|float|null>>  $filas
     * @param  array{titulo: string, datos: array<int, array{etiqueta: string, valor: float}>, formato?: string, unidad?: string, horizontal?: bool}|null  $grafica
     */
    public function __construct(public array $columnas, public array $filas, public ?array $grafica = null) {}

    /**
     * Quita las columnas de costos para quien no tiene permiso de verlas.
     */
    public function sinPrivadas(): self
    {
        $visibles = array_keys(array_filter($this->columnas, fn (array $columna): bool => ! ($columna['privada'] ?? false)));
        $elegir = fn (array $lista): array => array_map(fn (int $indice) => $lista[$indice], $visibles);

        return new self($elegir($this->columnas), array_map($elegir, $this->filas), $this->grafica);
    }

    public function buscar(string $texto): self
    {
        if ($texto === '') {
            return $this;
        }

        $coincide = fn (array $fila): bool => collect($fila)->contains(fn ($valor): bool => is_string($valor) && mb_stripos($valor, $texto) !== false);

        return new self($this->columnas, array_values(array_filter($this->filas, $coincide)), $this->grafica);
    }

    /**
     * Suma de cada columna que se puede totalizar. Las demás quedan en null.
     *
     * @return array<int, string|null>
     */
    public function totales(): array
    {
        return array_map(
            fn (int $indice): ?string => ($this->columnas[$indice]['total'] ?? false)
                ? array_reduce($this->filas, fn (string $suma, array $fila): string => bcadd($suma, (string) $fila[$indice], 2), '0')
                : null,
            array_keys($this->columnas),
        );
    }

    public static function mostrar(string|int|float|null $valor, string $tipo): string
    {
        return match (true) {
            $valor === null => '',
            $tipo === 'dinero' => Formato::dinero($valor),
            $tipo === 'numero' => Formato::numero($valor),
            default => (string) $valor,
        };
    }
}
