<?php

namespace App\DTOs;

readonly class RegistrarMedicamentoDTO
{
    public function __construct(
        public string $nombre,
        public ?int $diasAviso,
    ) {}
}
