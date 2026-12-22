<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Evento que suma (H2). NO almacena columna de saldo (RN-01).
 */
class Lote extends Model
{
    protected $table = 'lotes';

    protected $fillable = [
        'medicamento_id',
        'codigo_lote',
        'cantidad_inicial',
        'fecha_vencimiento',
    ];

    protected function casts(): array
    {
        return [
            'medicamento_id' => 'integer',
            'cantidad_inicial' => 'integer',
            'fecha_vencimiento' => 'date:Y-m-d',
        ];
    }

    public function medicamento(): BelongsTo
    {
        return $this->belongsTo(Medicamento::class, 'medicamento_id');
    }

    public function dispensaciones(): HasMany
    {
        return $this->hasMany(Dispensacion::class, 'lote_id');
    }
}
