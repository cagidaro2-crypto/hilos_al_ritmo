<?php

namespace App\Http\Controllers;

use App\Models\CategoriaGasto;

class CategoriaGastoController extends CatalogoController
{
    protected string $modelo = CategoriaGasto::class;

    protected string $ruta = 'categorias-gasto';

    protected string $relacion = 'gastos';

    protected string $titulo = 'Categorías de gasto';

    protected string $singular = 'categoría de gasto';

    protected string $descripcion = 'Muestran en qué se va el dinero.';

    protected array $pestanas = ['Gastos' => 'gastos.index', 'Categorías de gasto' => 'categorias-gasto.index'];
}
