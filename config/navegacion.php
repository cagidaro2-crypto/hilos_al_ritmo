<?php

/*
 * Menú lateral. Cada módulo se activa solo cuando existe su ruta;
 * mientras tanto aparece como "Pronto". Cada persona ve solo lo que tiene autorizado.
 */
return [
    'General' => [
        ['texto' => 'Inicio', 'icono' => 'layout-dashboard', 'ruta' => 'inicio'],
    ],
    'Taller' => [
        ['texto' => 'Materiales', 'icono' => 'boxes', 'ruta' => 'materiales.index', 'permiso' => 'materiales'],
        ['texto' => 'Categorías', 'icono' => 'tags', 'ruta' => 'categorias.index', 'permiso' => 'materiales'],
        ['texto' => 'Colores', 'icono' => 'palette', 'ruta' => 'colores.index', 'permiso' => 'materiales'],
        ['texto' => 'Diseños', 'icono' => 'gem', 'ruta' => 'disenos.index', 'permiso' => 'disenos'],
        ['texto' => 'Producción', 'icono' => 'hammer', 'ruta' => 'producciones.index', 'permiso' => 'produccion'],
        ['texto' => 'Productos terminados', 'icono' => 'package', 'ruta' => 'productos.index', 'permiso' => 'productos'],
    ],
    'Negocio' => [
        ['texto' => 'Compras', 'icono' => 'shopping-cart', 'ruta' => 'compras.index', 'permiso' => 'compras'],
        ['texto' => 'Proveedores', 'icono' => 'truck', 'ruta' => 'proveedores.index', 'permiso' => 'proveedores'],
        ['texto' => 'Ventas', 'icono' => 'shopping-bag', 'ruta' => 'ventas.index', 'permiso' => 'ventas'],
        ['texto' => 'Clientes', 'icono' => 'users', 'ruta' => 'clientes.index', 'permiso' => 'clientes'],
        ['texto' => 'Gastos', 'icono' => 'receipt', 'ruta' => 'gastos.index', 'permiso' => 'gastos'],
    ],
    'Control' => [
        ['texto' => 'Ganancias', 'icono' => 'trending-up', 'ruta' => 'ganancias.index', 'permiso' => 'ganancias'],
        ['texto' => 'Reportes', 'icono' => 'chart-column', 'ruta' => 'reportes.index', 'permiso' => 'reportes'],
        ['texto' => 'Usuarios', 'icono' => 'user-cog', 'ruta' => 'usuarios.index', 'permiso' => 'usuarios'],
    ],
];
