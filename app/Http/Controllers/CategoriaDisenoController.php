<?php

namespace App\Http\Controllers;

use App\Models\CategoriaDiseno;

class CategoriaDisenoController extends CatalogoController
{
    protected string $modelo = CategoriaDiseno::class;

    protected string $ruta = 'categorias-diseno';

    protected string $relacion = 'disenos';

    protected string $titulo = 'Categorías de diseño';

    protected string $singular = 'categoría de diseño';

    protected string $descripcion = 'Agrupan tus manillas por estilo.';

    protected array $pestanas = ['Diseños' => 'disenos.index', 'Categorías de diseño' => 'categorias-diseno.index'];
}
