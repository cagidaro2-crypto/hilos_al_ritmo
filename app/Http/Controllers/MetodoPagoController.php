<?php

namespace App\Http\Controllers;

use App\Models\MetodoPago;

class MetodoPagoController extends CatalogoController
{
    protected string $modelo = MetodoPago::class;

    protected string $ruta = 'metodos-pago';

    protected string $relacion = 'ventas';

    protected string $titulo = 'Métodos de pago';

    protected string $singular = 'método de pago';

    protected string $descripcion = 'Cómo te pagan tus clientes.';

    protected array $pestanas = ['Ventas' => 'ventas.index', 'Métodos de pago' => 'metodos-pago.index'];

    protected bool $conEstado = true;
}
