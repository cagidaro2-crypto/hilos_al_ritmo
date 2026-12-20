<?php

namespace App\Exceptions;

use RuntimeException;

/**
 * Regla del negocio que impide completar una operación. Su mensaje se muestra a la persona.
 */
class OperacionInvalida extends RuntimeException {}
