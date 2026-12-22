<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Evento que resta (H3). Siempre se registra mediante DispensacionService (RN-02, RN-03).
 */
class Dispensacion extends Model
{
    protected $table = 'dispensaciones';

    protected $fillable = [
        'lote_id',
        'cantidad',
        'fecha_dispensacion',
        'observacion',
    ];

    protected function casts(): array
    {
        return [
            'lote_id' => 'integer',
            'cantidad' => 'integer',
            'fecha_dispensacion' => 'date:Y-m-d',
        ];
    }

    public function lote(): BelongsTo
    {
        return $this->belongsTo(Lote::class, 'lote_id');
    }
}
