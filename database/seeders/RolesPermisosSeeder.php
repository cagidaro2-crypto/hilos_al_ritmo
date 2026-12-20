<?php

namespace Database\Seeders;

use App\Models\Permiso;
use App\Models\Rol;
use Illuminate\Database\Seeder;

class RolesPermisosSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Administrador', 'Usuario'] as $nombre) {
            Rol::firstOrCreate(['nombre' => $nombre]);
        }

        $permisos = [
            'materiales' => 'Administrar materiales, categorías y colores',
            'proveedores' => 'Administrar proveedores',
            'compras' => 'Registrar compras',
            'disenos' => 'Administrar diseños de manillas',
            'produccion' => 'Registrar producción',
            'productos' => 'Consultar y administrar productos terminados',
            'ventas' => 'Registrar ventas',
            'descuentos' => 'Aplicar descuentos en ventas',
            'clientes' => 'Administrar clientes',
            'gastos' => 'Registrar gastos',
            'ganancias' => 'Consultar costos y ganancias',
            'reportes' => 'Consultar y exportar reportes',
        ];

        foreach ($permisos as $clave => $descripcion) {
            Permiso::firstOrCreate(['clave' => $clave], ['descripcion' => $descripcion]);
        }
    }
}
