<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConfiguracionDss extends Model
{
    protected $table = 'configuracion_dss';

    protected $primaryKey = 'clave';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    protected $fillable = [
        'clave',
        'valor_fecha',
        'descripcion',
    ];

    protected function casts(): array
    {
        return [
            'valor_fecha' => 'date:Y-m-d',
        ];
    }

    public static function fechaCorte(): string
    {
        $fecha = static::query()->where('clave', 'fecha_corte')->value('valor_fecha');

        if ($fecha === null) {
            throw new \RuntimeException('No existe la clave "fecha_corte" en configuracion_dss.');
        }

        return substr((string) $fecha, 0, 10);
    }
}
