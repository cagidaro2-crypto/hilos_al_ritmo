<?php

namespace App\Enums;

enum TipoMovimiento: string
{
    case Inicial = 'inicial';
    case Compra = 'compra';
    case Produccion = 'produccion';
    case Venta = 'venta';
    case Ajuste = 'ajuste';
    case Anulacion = 'anulacion';

    public function etiqueta(): string
    {
        return match ($this) {
            self::Inicial => 'Existencia inicial',
            self::Compra => 'Compra',
            self::Produccion => 'Producción',
            self::Venta => 'Venta',
            self::Ajuste => 'Ajuste',
            self::Anulacion => 'Anulación',
        };
    }
}
