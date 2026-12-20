<?php

namespace App\Enums;

enum Reporte: string
{
    case Inventario = 'inventario';
    case StockBajo = 'stock-bajo';
    case Agotados = 'agotados';
    case Movimientos = 'movimientos';
    case Consumo = 'consumo';
    case Produccion = 'produccion';
    case Terminados = 'terminados';
    case Compras = 'compras';
    case Ventas = 'ventas';
    case MasVendidos = 'mas-vendidos';
    case Clientes = 'clientes';
    case Gastos = 'gastos';
    case Costos = 'costos';
    case Ganancias = 'ganancias';

    public function titulo(): string
    {
        return match ($this) {
            self::Inventario => 'Inventario de materiales',
            self::StockBajo => 'Materiales con stock bajo',
            self::Agotados => 'Materiales agotados',
            self::Movimientos => 'Entradas y salidas',
            self::Consumo => 'Consumo de materiales',
            self::Produccion => 'Producción',
            self::Terminados => 'Productos terminados',
            self::Compras => 'Compras',
            self::Ventas => 'Ventas',
            self::MasVendidos => 'Diseños más vendidos',
            self::Clientes => 'Clientes',
            self::Gastos => 'Gastos',
            self::Costos => 'Costos de producción',
            self::Ganancias => 'Ganancias',
        };
    }

    public function descripcion(): string
    {
        return match ($this) {
            self::Inventario => 'Lo que tienes hoy de cada material.',
            self::StockBajo => 'Lo que conviene comprar pronto.',
            self::Agotados => 'Lo que ya no tienes.',
            self::Movimientos => 'Cada cambio del inventario de materiales.',
            self::Consumo => 'Cuánto material se gastó produciendo.',
            self::Produccion => 'Las manillas que se elaboraron.',
            self::Terminados => 'Las manillas listas para vender hoy.',
            self::Compras => 'Las compras confirmadas a proveedores.',
            self::Ventas => 'Las ventas confirmadas, una por una.',
            self::MasVendidos => 'Qué manillas prefieren tus clientes.',
            self::Clientes => 'Cuánto compró cada cliente.',
            self::Gastos => 'Los gastos operativos del negocio.',
            self::Costos => 'Cuánto costó elaborar cada diseño.',
            self::Ganancias => 'El resultado de cada mes.',
        };
    }

    /**
     * Los reportes de existencias muestran el día de hoy y no usan fechas.
     */
    public function usaFechas(): bool
    {
        return ! in_array($this, [self::Inventario, self::StockBajo, self::Agotados, self::Terminados], true);
    }

    /**
     * Estos reportes muestran costos, así que piden también ese permiso.
     */
    public function exigeGanancias(): bool
    {
        return in_array($this, [self::Costos, self::Ganancias], true);
    }
}
