<?php

namespace App\DTOs;

readonly class ResumenAlertasDTO
{
    public function __construct(
        public string $fechaCorte,
        public int $totalLotes,
        public int $lotesEnAlerta,
        public int $brechaTotal,
        public int $lotesVigentes,
        public int $lotesSinUmbral,
        public int $lotesVencidos,
        public int $lotesAgotados,
    ) {}

    public function toArray(): array
    {
        return [
            'fecha_corte' => $this->fechaCorte,
            'total_lotes' => $this->totalLotes,
            'lotes_en_alerta' => $this->lotesEnAlerta,
            'brecha_total' => $this->brechaTotal,
            'lotes_vigentes' => $this->lotesVigentes,
            'lotes_sin_umbral' => $this->lotesSinUmbral,
            'lotes_vencidos' => $this->lotesVencidos,
            'lotes_agotados' => $this->lotesAgotados,
        ];
    }
}
