<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Dataset dorado oficial de Botica «San Rafael» (P-01).
 *
 * fecha_corte = 2026-12-10 (sin CURRENT_DATE, para reproducibilidad temporal).
 *
 * Verificación manual:
 *  - LOTE-A (Paracetamol 500mg, dias_aviso=30, 100-25=75, vence 2026-12-22):
 *      dias_restantes = 12 < 30  => EN_ALERTA, en_alerta = 1, brecha = 18
 *  - LOTE-B (Paracetamol 500mg, dias_aviso=30, 200-10=190, vence 2027-01-09):
 *      dias_restantes = 30 == 30 => VIGENTE (igualdad NO alerta, RN-04), brecha = 0
 *  - LOTE-C (Ibuprofeno 400mg, dias_aviso=NULL, 150-0=150, vence 2027-01-24):
 *      dias_restantes = 45, NULL => SIN_UMBRAL (RN-05), brecha = 0
 *  - LOTE-D (Omeprazol 20mg, dias_aviso=15, 50-0=50, vence 2026-12-05):
 *      dias_restantes = -5 <= 0  => VENCIDO (caso de rechazo RN-02), brecha = 0
 *
 * Resumen esperado: 1 lote en alerta · brecha total = 18.
 */
class BoticaSanRafaelSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            DB::table('configuracion_dss')->updateOrInsert(
                ['clave' => 'fecha_corte'],
                [
                    'valor_fecha' => '2026-12-10',
                    'descripcion' => 'Fecha fija para reproducibilidad temporal del DSS',
                ]
            );

            $paracetamolId = $this->upsertMedicamento('Paracetamol 500mg', 30);
            $ibuprofenoId = $this->upsertMedicamento('Ibuprofeno 400mg', null);
            $omeprazolId = $this->upsertMedicamento('Omeprazol 20mg', 15);

            $loteAId = $this->upsertLote($paracetamolId, 'LOTE-A', 100, '2026-12-22');
            $loteBId = $this->upsertLote($paracetamolId, 'LOTE-B', 200, '2027-01-09');
            $this->upsertLote($ibuprofenoId, 'LOTE-C', 150, '2027-01-24');
            $this->upsertLote($omeprazolId, 'LOTE-D', 50, '2026-12-05');

            $this->seedDispensacionSiNoExiste($loteAId, 25, '2026-12-08', 'Dispensación mostrador');
            $this->seedDispensacionSiNoExiste($loteBId, 10, '2026-12-09', 'Dispensación mostrador');
        });
    }

    private function upsertMedicamento(string $nombre, ?int $diasAviso): int
    {
        $existente = DB::table('medicamentos')->where('nombre', $nombre)->first();

        if ($existente) {
            DB::table('medicamentos')->where('id', $existente->id)->update([
                'dias_aviso' => $diasAviso,
                'updated_at' => now(),
            ]);

            return (int) $existente->id;
        }

        return (int) DB::table('medicamentos')->insertGetId([
            'nombre' => $nombre,
            'dias_aviso' => $diasAviso,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function upsertLote(int $medicamentoId, string $codigoLote, int $cantidadInicial, string $fechaVencimiento): int
    {
        $existente = DB::table('lotes')
            ->where('medicamento_id', $medicamentoId)
            ->where('codigo_lote', $codigoLote)
            ->first();

        if ($existente) {
            DB::table('lotes')->where('id', $existente->id)->update([
                'cantidad_inicial' => $cantidadInicial,
                'fecha_vencimiento' => $fechaVencimiento,
                'updated_at' => now(),
            ]);

            return (int) $existente->id;
        }

        return (int) DB::table('lotes')->insertGetId([
            'medicamento_id' => $medicamentoId,
            'codigo_lote' => $codigoLote,
            'cantidad_inicial' => $cantidadInicial,
            'fecha_vencimiento' => $fechaVencimiento,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function seedDispensacionSiNoExiste(int $loteId, int $cantidad, string $fecha, string $observacion): void
    {
        $existe = DB::table('dispensaciones')
            ->where('lote_id', $loteId)
            ->where('cantidad', $cantidad)
            ->where('fecha_dispensacion', $fecha)
            ->where('observacion', $observacion)
            ->exists();

        if (! $existe) {
            DB::table('dispensaciones')->insert([
                'lote_id' => $loteId,
                'cantidad' => $cantidad,
                'fecha_dispensacion' => $fecha,
                'observacion' => $observacion,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
