<?php

namespace App\Exceptions;

use RuntimeException;

/**
 * Excepción de dominio para violaciones de reglas SUA (RN-01 a RN-05).
 * Se renderiza como Problem Details (RFC 7807) en los endpoints API.
 */
class ReglaNegocioException extends RuntimeException
{
    public function __construct(
        public readonly string $codigoRegla,
        public readonly string $titulo,
        string $detalle,
        public readonly int $httpStatus = 409,
    ) {
        parent::__construct($detalle);
    }
}
