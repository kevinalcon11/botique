<?php

namespace App\DTOs;

use App\Models\SaldoLote;

readonly class SaldoLoteDTO
{
    public function __construct(
        public int $loteId,
        public string $codigoLote,
        public int $medicamentoId,
        public string $medicamento,
        public ?int $diasAviso,
        public int $cantidadInicial,
        public int $totalDispensado,
        public int $saldoDisponible,
        public string $fechaVencimiento,
        public string $fechaCorte,
        public int $diasRestantes,
        public string $estado,
        public bool $enAlerta,
        public int $brecha,
    ) {}

    public static function fromModel(SaldoLote $row): self
    {
        return new self(
            loteId: (int) $row->lote_id,
            codigoLote: (string) $row->codigo_lote,
            medicamentoId: (int) $row->medicamento_id,
            medicamento: (string) $row->medicamento,
            diasAviso: $row->dias_aviso !== null ? (int) $row->dias_aviso : null,
            cantidadInicial: (int) $row->cantidad_inicial,
            totalDispensado: (int) $row->total_dispensado,
            saldoDisponible: (int) $row->saldo_disponible,
            fechaVencimiento: substr((string) $row->fecha_vencimiento, 0, 10),
            fechaCorte: substr((string) $row->fecha_corte, 0, 10),
            diasRestantes: (int) $row->dias_restantes,
            estado: (string) $row->estado,
            enAlerta: (bool) $row->en_alerta,
            brecha: (int) $row->brecha,
        );
    }

    public function toArray(): array
    {
        return [
            'lote_id' => $this->loteId,
            'codigo_lote' => $this->codigoLote,
            'medicamento_id' => $this->medicamentoId,
            'medicamento' => $this->medicamento,
            'dias_aviso' => $this->diasAviso,
            'cantidad_inicial' => $this->cantidadInicial,
            'total_dispensado' => $this->totalDispensado,
            'saldo_disponible' => $this->saldoDisponible,
            'fecha_vencimiento' => $this->fechaVencimiento,
            'fecha_corte' => $this->fechaCorte,
            'dias_restantes' => $this->diasRestantes,
            'estado' => $this->estado,
            'en_alerta' => $this->enAlerta,
            'brecha' => $this->brecha,
        ];
    }
}
