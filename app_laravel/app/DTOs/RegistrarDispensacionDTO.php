<?php

namespace App\DTOs;

readonly class RegistrarDispensacionDTO
{
    public function __construct(
        public int $loteId,
        public int $cantidad,
        public string $fechaDispensacion,
        public ?string $observacion = null,
    ) {}
}
