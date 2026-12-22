<?php

namespace App\Services;

use App\DTOs\ActualizarUmbralDTO;
use App\DTOs\RegistrarMedicamentoDTO;
use App\Exceptions\ReglaNegocioException;
use App\Models\Medicamento;
use Illuminate\Database\Eloquent\Collection;

class MedicamentoService
{
    /**
     * Lista todos los medicamentos con cantidad de lotes registrados.
     *
     * @return Collection<int, Medicamento>
     */
    public function listar(): Collection
    {
        return Medicamento::query()
            ->withCount('lotes')
            ->orderBy('nombre')
            ->get();
    }

    /**
     * H1 — Registra un nuevo medicamento con nombre único y umbral opcional (RN-03, RN-05).
     */
    public function registrar(RegistrarMedicamentoDTO $dto): Medicamento
    {
        $nombre = trim($dto->nombre);
        if ($nombre === '') {
            throw new ReglaNegocioException(
                codigoRegla: 'RN-03',
                titulo: 'Nombre inválido',
                detalle: 'El nombre del medicamento es obligatorio.',
                httpStatus: 422,
            );
        }

        $this->validarUmbral($dto->diasAviso);

        if (Medicamento::query()->where('nombre', $nombre)->exists()) {
            throw new ReglaNegocioException(
                codigoRegla: 'RN-02',
                titulo: 'Medicamento duplicado',
                detalle: "Ya existe un medicamento registrado con el nombre «{$nombre}».",
                httpStatus: 409,
            );
        }

        return Medicamento::query()->create([
            'nombre' => $nombre,
            'dias_aviso' => $dto->diasAviso,
        ]);
    }

    /**
     * H5 — Configura o limpia (NULL) el umbral dias_aviso de un medicamento (RN-03, RN-05).
     */
    public function actualizarUmbral(ActualizarUmbralDTO $dto): Medicamento
    {
        $this->validarUmbral($dto->diasAviso);

        $medicamento = Medicamento::query()->findOrFail($dto->medicamentoId);
        $medicamento->dias_aviso = $dto->diasAviso;
        $medicamento->save();

        return $medicamento->refresh();
    }

    private function validarUmbral(?int $diasAviso): void
    {
        if ($diasAviso !== null && $diasAviso <= 0) {
            throw new ReglaNegocioException(
                codigoRegla: 'RN-03',
                titulo: 'Umbral inválido',
                detalle: 'Los días de aviso deben ser mayores a 0 o dejarse vacíos.',
                httpStatus: 422,
            );
        }
    }
}
