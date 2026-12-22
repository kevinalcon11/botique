<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            $existe = DB::selectOne(
                'SELECT 1 AS ok FROM information_schema.views WHERE table_schema = DATABASE() AND table_name = ?',
                ['v_saldo_lotes']
            );

            if ($existe !== null) {
                return;
            }
        }

        DB::statement('DROP VIEW IF EXISTS v_saldo_lotes');

        $diasRestantesExpr = DB::getDriverName() === 'sqlite'
            ? 'CAST(julianday(l.fecha_vencimiento) - julianday(c.valor_fecha) AS INTEGER)'
            : 'DATEDIFF(l.fecha_vencimiento, c.valor_fecha)';

        DB::statement("
            CREATE VIEW v_saldo_lotes AS
            SELECT
                l.id AS lote_id,
                l.codigo_lote,
                m.id AS medicamento_id,
                m.nombre AS medicamento,
                m.dias_aviso,
                l.cantidad_inicial,
                COALESCE(SUM(d.cantidad), 0) AS total_dispensado,
                (l.cantidad_inicial - COALESCE(SUM(d.cantidad), 0)) AS saldo_disponible,
                l.fecha_vencimiento,
                c.valor_fecha AS fecha_corte,
                {$diasRestantesExpr} AS dias_restantes,
                CASE
                    WHEN (l.cantidad_inicial - COALESCE(SUM(d.cantidad), 0)) <= 0 THEN 'AGOTADO'
                    WHEN l.fecha_vencimiento <= c.valor_fecha THEN 'VENCIDO'
                    WHEN m.dias_aviso IS NULL THEN 'SIN_UMBRAL'
                    WHEN {$diasRestantesExpr} < m.dias_aviso THEN 'EN_ALERTA'
                    ELSE 'VIGENTE'
                END AS estado,
                CASE
                    WHEN (l.cantidad_inicial - COALESCE(SUM(d.cantidad), 0)) > 0
                         AND l.fecha_vencimiento > c.valor_fecha
                         AND m.dias_aviso IS NOT NULL
                         AND {$diasRestantesExpr} < m.dias_aviso
                    THEN 1
                    ELSE 0
                END AS en_alerta,
                CASE
                    WHEN (l.cantidad_inicial - COALESCE(SUM(d.cantidad), 0)) > 0
                         AND l.fecha_vencimiento > c.valor_fecha
                         AND m.dias_aviso IS NOT NULL
                         AND {$diasRestantesExpr} < m.dias_aviso
                    THEN (m.dias_aviso - {$diasRestantesExpr})
                    ELSE 0
                END AS brecha
            FROM lotes l
            INNER JOIN medicamentos m ON m.id = l.medicamento_id
            CROSS JOIN configuracion_dss c
            LEFT JOIN dispensaciones d ON d.lote_id = l.id
            WHERE c.clave = 'fecha_corte'
            GROUP BY
                l.id,
                l.codigo_lote,
                m.id,
                m.nombre,
                m.dias_aviso,
                l.cantidad_inicial,
                l.fecha_vencimiento,
                c.valor_fecha
        ");
    }

    public function down(): void
    {
        DB::statement('DROP VIEW IF EXISTS v_saldo_lotes');
    }
};
