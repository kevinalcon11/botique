<?php

namespace App\DTOs;

readonly class RegistrarLoteDTO
{
    public function __construct(
        public int $medicamentoId,
        public string $codigoLote,
        public int $cantidadInicial,
        public string $fechaVencimiento,
    ) {}
}
