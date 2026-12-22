<?php

namespace App\DTOs;

readonly class ActualizarUmbralDTO
{
    public function __construct(
        public int $medicamentoId,
        public ?int $diasAviso,
    ) {}
}
