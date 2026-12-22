<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use LogicException;

/**
 * Modelo de solo lectura respaldado por la vista SQL v_saldo_lotes (RN-01).
 */
class SaldoLote extends Model
{
    protected $table = 'v_saldo_lotes';

    protected $primaryKey = 'lote_id';

    public $incrementing = false;

    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'lote_id' => 'integer',
            'medicamento_id' => 'integer',
            'dias_aviso' => 'integer',
            'cantidad_inicial' => 'integer',
            'total_dispensado' => 'integer',
            'saldo_disponible' => 'integer',
            'dias_restantes' => 'integer',
            'en_alerta' => 'boolean',
            'brecha' => 'integer',
        ];
    }

    public function save(array $options = []): bool
    {
        throw new LogicException('v_saldo_lotes es una vista de solo lectura (RN-01).');
    }

    public function delete(): ?bool
    {
        throw new LogicException('v_saldo_lotes es una vista de solo lectura (RN-01).');
    }
}
