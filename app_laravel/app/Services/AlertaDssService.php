<?php

namespace App\Services;

use App\DTOs\ResumenAlertasDTO;
use App\DTOs\SaldoLoteDTO;
use App\Models\ConfiguracionDss;
use App\Models\SaldoLote;
use Illuminate\Support\Collection;

/**
 * Servicio DSS de lectura.
 * Todas las consultas leen EXCLUSIVAMENTE de la vista SQL v_saldo_lotes (RN-01, RN-04, RN-05).
 */
class AlertaDssService
{
    /**
     * H4 — Consulta el saldo derivado de todos los lotes desde v_saldo_lotes.
     *
     * @return Collection<int, SaldoLoteDTO>
     */
    public function consultarSaldos(): Collection
    {
        return SaldoLote::query()
            ->orderBy('dias_restantes')
            ->orderBy('codigo_lote')
            ->get()
            ->map(fn (SaldoLote $row): SaldoLoteDTO => SaldoLoteDTO::fromModel($row));
    }

    /**
     * H6 — Consulta únicamente los lotes en alerta estricta (en_alerta = 1), con su brecha.
     * Igualdad (dias_restantes == dias_aviso) y umbral NULL nunca aparecen aquí.
     *
     * @return Collection<int, SaldoLoteDTO>
     */
    public function consultarAlertas(): Collection
    {
        return SaldoLote::query()
            ->where('en_alerta', 1)
            ->orderByDesc('brecha')
            ->orderBy('dias_restantes')
            ->orderBy('codigo_lote')
            ->get()
            ->map(fn (SaldoLote $row): SaldoLoteDTO => SaldoLoteDTO::fromModel($row));
    }

    /**
     * H7 — Panel completo ordenado por brecha descendente (priorizando los más urgentes).
     *
     * @return Collection<int, SaldoLoteDTO>
     */
    public function consultarPanel(): Collection
    {
        return SaldoLote::query()
            ->orderByDesc('en_alerta')
            ->orderByDesc('brecha')
            ->orderBy('dias_restantes')
            ->orderBy('codigo_lote')
            ->get()
            ->map(fn (SaldoLote $row): SaldoLoteDTO => SaldoLoteDTO::fromModel($row));
    }

    /**
     * H8 — Resumen ejecutivo que responde la pregunta base (n.º en alerta + brecha total).
     */
    public function consultarResumen(): ResumenAlertasDTO
    {
        $filas = SaldoLote::query()->get();
        $fechaCorte = $filas->first() !== null
            ? substr((string) $filas->first()->fecha_corte, 0, 10)
            : ConfiguracionDss::fechaCorte();

        return new ResumenAlertasDTO(
            fechaCorte: $fechaCorte,
            totalLotes: $filas->count(),
            lotesEnAlerta: $filas->where('en_alerta', true)->count(),
            brechaTotal: (int) $filas->where('en_alerta', true)->sum('brecha'),
            lotesVigentes: $filas->where('estado', 'VIGENTE')->count(),
            lotesSinUmbral: $filas->where('estado', 'SIN_UMBRAL')->count(),
            lotesVencidos: $filas->where('estado', 'VENCIDO')->count(),
            lotesAgotados: $filas->where('estado', 'AGOTADO')->count(),
        );
    }
}
