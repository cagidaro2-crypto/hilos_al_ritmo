<?php

namespace Database\Seeders;

use App\Enums\ClasificacionMaterial;
use App\Models\Categoria;
use App\Models\CategoriaDiseno;
use App\Models\CategoriaGasto;
use App\Models\Color;
use App\Models\MetodoPago;
use App\Models\TipoAccesorio;
use Illuminate\Database\Seeder;

class CatalogosSeeder extends Seeder
{
    /**
     * Listas iniciales. Se puede ejecutar varias veces sin duplicar registros.
     */
    public function run(): void
    {
        $categorias = [
            'Hilo chino' => ClasificacionMaterial::Hilo,
            'Cola de ratón' => ClasificacionMaterial::Hilo,
            'Mostacillas' => ClasificacionMaterial::Cuenta,
            'Cuentas decorativas' => ClasificacionMaterial::Cuenta,
            'Dijes' => ClasificacionMaterial::Accesorio,
            'Broches' => ClasificacionMaterial::Accesorio,
            'Accesorios decorativos' => ClasificacionMaterial::Accesorio,
            'Otros materiales' => ClasificacionMaterial::Otro,
        ];

        foreach ($categorias as $nombre => $clasificacion) {
            Categoria::firstOrCreate(['nombre' => $nombre], ['clasificacion' => $clasificacion]);
        }

        $colores = [
            'Lila' => '#C8A2C8',
            'Morado' => '#6A3D9A',
            'Blanco' => '#FFFFFF',
            'Negro' => '#1A1A1A',
            'Gris' => '#9E9E9E',
            'Rojo' => '#C62828',
            'Rosado' => '#F48FB1',
            'Azul' => '#1E5AA8',
            'Verde' => '#2E7D32',
            'Amarillo' => '#FBC02D',
            'Naranja' => '#EF6C00',
            'Café' => '#6D4C41',
            'Dorado' => '#C9A227',
            'Plateado' => '#C0C0C0',
        ];

        foreach ($colores as $nombre => $codigo) {
            Color::firstOrCreate(['nombre' => $nombre], ['codigo_hex' => $codigo]);
        }

        foreach (['Dije', 'Broche', 'Decorativo'] as $nombre) {
            TipoAccesorio::firstOrCreate(['nombre' => $nombre]);
        }

        foreach (['Trenzadas', 'Macramé', 'Con dije', 'Mostacilla'] as $nombre) {
            CategoriaDiseno::firstOrCreate(['nombre' => $nombre]);
        }

        foreach (['Efectivo', 'Transferencia'] as $nombre) {
            MetodoPago::firstOrCreate(['nombre' => $nombre]);
        }

        foreach (['Empaques', 'Transporte', 'Herramientas', 'Servicios', 'Otros gastos'] as $nombre) {
            CategoriaGasto::firstOrCreate(['nombre' => $nombre]);
        }
    }
}
