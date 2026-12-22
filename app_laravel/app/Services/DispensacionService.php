<?php

namespace App\Services;

use App\DTOs\RegistrarDispensacionDTO;
use App\DTOs\SaldoLoteDTO;
use App\Exceptions\ReglaNegocioException;
use App\Models\ConfiguracionDss;
use App\Models\Dispensacion;
use App\Models\Lote;
use App\Models\SaldoLote;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class DispensacionService
{
    /**
     * @return Collection<int, Dispensacion>
     */
    public function listarRecientes(int $limite = 20): Collection
    {
        return Dispensacion::query()
            ->with('lote.medicamento')
            ->orderByDesc('fecha_dispensacion')
            ->orderByDesc('id')
            ->limit($limite)
            ->get();
    }

    /**
     * H3 — Registra una dispensación en transacción con bloqueo FOR UPDATE (RN-01, RN-02, RN-03).
     * Rechaza sin alterar el saldo si:
     *  - cantidad <= 0 (RN-03)
     *  - el lote está vencido contra fecha_corte (RN-02)
     *  - cantidad > saldo disponible derivado (RN-02)
     *
     * @return array{dispensacion: Dispensacion, saldo: SaldoLoteDTO}
     */
    public function registrar(RegistrarDispensacionDTO $dto): array
    {
        if ($dto->cantidad <= 0) {
            throw new ReglaNegocioException(
                codigoRegla: 'RN-03',
                titulo: 'Cantidad inválida',
                detalle: 'La cantidad a dispensar debe ser mayor a cero. No se alteró el saldo.',
                httpStatus: 422,
            );
        }

        return DB::transaction(function () use ($dto): array {
            $lote = Lote::query()
                ->whereKey($dto->loteId)
                ->lockForUpdate()
                ->firstOrFail();

            $fechaCorte = ConfiguracionDss::fechaCorte();
            $fechaVencimiento = substr((string) $lote->fecha_vencimiento, 0, 10);

            if ($fechaVencimiento <= $fechaCorte) {
                throw new ReglaNegocioException(
                    codigoRegla: 'RN-02',
                    titulo: 'Lote vencido',
                    detalle: "Operación rechazada: el lote {$lote->codigo_lote} venció el {$fechaVencimiento} (fecha de corte: {$fechaCorte}). No se alteró el saldo.",
                    httpStatus: 409,
                );
            }

            $totalDispensado = (int) Dispensacion::query()
                ->where('lote_id', $lote->id)
                ->sum('cantidad');

            $saldoDisponible = (int) $lote->cantidad_inicial - $totalDispensado;

            if ($dto->cantidad > $saldoDisponible) {
                throw new ReglaNegocioException(
                    codigoRegla: 'RN-02',
                    titulo: 'Saldo insuficiente',
                    detalle: "Operación rechazada: intentó dispensar {$dto->cantidad} unidades de {$lote->codigo_lote}, pero el saldo disponible es {$saldoDisponible}. No se alteró el saldo.",
                    httpStatus: 409,
                );
            }

            $observacion = $dto->observacion !== null ? trim($dto->observacion) : null;

            $dispensacion = Dispensacion::query()->create([
                'lote_id' => $lote->id,
                'cantidad' => $dto->cantidad,
                'fecha_dispensacion' => $dto->fechaDispensacion,
                'observacion' => $observacion === '' ? null : $observacion,
            ]);

            $saldo = SaldoLote::query()->findOrFail($lote->id);

            return [
                'dispensacion' => $dispensacion->load('lote.medicamento'),
                'saldo' => SaldoLoteDTO::fromModel($saldo),
            ];
        });
    }
}
