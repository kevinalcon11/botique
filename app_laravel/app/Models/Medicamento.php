<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Medicamento extends Model
{
    protected $table = 'medicamentos';

    protected $fillable = [
        'nombre',
        'dias_aviso',
    ];

    protected function casts(): array
    {
        return [
            'dias_aviso' => 'integer',
        ];
    }

    public function lotes(): HasMany
    {
        return $this->hasMany(Lote::class, 'medicamento_id');
    }
}
