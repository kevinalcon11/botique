<?php

namespace App\Services;

use App\DTOs\RegistrarLoteDTO;
use App\Exceptions\ReglaNegocioException;
use App\Models\Lote;
use Illuminate\Database\Eloquent\Collection;

class LoteService
{
    /**
     * @return Collection<int, Lote>
     */
    public function listar(): Collection
    {
        return Lote::query()
            ->with('medicamento')
            ->orderBy('fecha_vencimiento')
            ->orderBy('codigo_lote')
            ->get();
    }

    /**
     * H2 — Registra el ingreso de un lote como evento que suma, sin columna de saldo (RN-01, RN-03).
     */
    public function registrar(RegistrarLoteDTO $dto): Lote
    {
        $codigoLote = trim($dto->codigoLote);

        if ($codigoLote === '') {
            throw new ReglaNegocioException(
                codigoRegla: 'RN-03',
                titulo: 'Código de lote inválido',
                detalle: 'El código de lote es obligatorio.',
                httpStatus: 422,
            );
        }

        if ($dto->cantidadInicial <= 0) {
            throw new ReglaNegocioException(
                codigoRegla: 'RN-03',
                titulo: 'Cantidad inválida',
                detalle: 'La cantidad inicial del lote debe ser mayor a cero.',
                httpStatus: 422,
            );
        }

        $duplicado = Lote::query()
            ->where('medicamento_id', $dto->medicamentoId)
            ->where('codigo_lote', $codigoLote)
            ->exists();

        if ($duplicado) {
            throw new ReglaNegocioException(
                codigoRegla: 'RN-02',
                titulo: 'Lote duplicado',
                detalle: "El medicamento seleccionado ya tiene un lote con código «{$codigoLote}».",
                httpStatus: 409,
            );
        }

        return Lote::query()->create([
            'medicamento_id' => $dto->medicamentoId,
            'codigo_lote' => $codigoLote,
            'cantidad_inicial' => $dto->cantidadInicial,
            'fecha_vencimiento' => $dto->fechaVencimiento,
        ])->load('medicamento');
    }
}
