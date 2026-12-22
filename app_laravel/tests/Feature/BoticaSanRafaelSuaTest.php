<?php

namespace Tests\Feature;

use App\Models\Lote;
use App\Models\Medicamento;
use App\Models\SaldoLote;
use Database\Seeders\BoticaSanRafaelSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use LogicException;
use Tests\TestCase;

class BoticaSanRafaelSuaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(BoticaSanRafaelSeeder::class);
    }

    public function test_dataset_dorado_cumple_p01_resumen_1_alerta_brecha_18(): void
    {
        $response = $this->getJson('/api/panel');
        $response->assertOk()
            ->assertJsonPath('resumen.fecha_corte', '2026-12-10')
            ->assertJsonPath('resumen.total_lotes', 4)
            ->assertJsonPath('resumen.lotes_en_alerta', 1)
            ->assertJsonPath('resumen.brecha_total', 18)
            ->assertJsonPath('resumen.lotes_vigentes', 1)
            ->assertJsonPath('resumen.lotes_sin_umbral', 1)
            ->assertJsonPath('resumen.lotes_vencidos', 1)
            ->assertJsonPath('resumen.lotes_agotados', 0);

        $data = collect($response->json('data'))->keyBy('codigo_lote');

        // LOTE-A: 12 d < 30 => EN_ALERTA, brecha = 18, saldo = 100 - 25 = 75
        $this->assertSame(75, $data['LOTE-A']['saldo_disponible']);
        $this->assertSame(12, $data['LOTE-A']['dias_restantes']);
        $this->assertSame('EN_ALERTA', $data['LOTE-A']['estado']);
        $this->assertTrue($data['LOTE-A']['en_alerta']);
        $this->assertSame(18, $data['LOTE-A']['brecha']);

        // LOTE-B: 30 d == 30 => VIGENTE (RN-04 igualdad NO alerta), saldo = 200 - 10 = 190
        $this->assertSame(190, $data['LOTE-B']['saldo_disponible']);
        $this->assertSame(30, $data['LOTE-B']['dias_restantes']);
        $this->assertSame('VIGENTE', $data['LOTE-B']['estado']);
        $this->assertFalse($data['LOTE-B']['en_alerta']);
        $this->assertSame(0, $data['LOTE-B']['brecha']);

        // LOTE-C: 45 d, dias_aviso NULL => SIN_UMBRAL (RN-05 sin alerta), saldo = 150
        $this->assertSame(150, $data['LOTE-C']['saldo_disponible']);
        $this->assertSame(45, $data['LOTE-C']['dias_restantes']);
        $this->assertNull($data['LOTE-C']['dias_aviso']);
        $this->assertSame('SIN_UMBRAL', $data['LOTE-C']['estado']);
        $this->assertFalse($data['LOTE-C']['en_alerta']);
        $this->assertSame(0, $data['LOTE-C']['brecha']);

        // LOTE-D: vencido (-5 d) => VENCIDO, no alerta
        $this->assertSame(50, $data['LOTE-D']['saldo_disponible']);
        $this->assertSame(-5, $data['LOTE-D']['dias_restantes']);
        $this->assertSame('VENCIDO', $data['LOTE-D']['estado']);
        $this->assertFalse($data['LOTE-D']['en_alerta']);
        $this->assertSame(0, $data['LOTE-D']['brecha']);
    }

    public function test_rn01_tabla_lotes_no_tiene_columna_saldo_y_vista_es_solo_lectura(): void
    {
        $this->assertFalse(Schema::hasColumn('lotes', 'saldo'));
        $this->assertFalse(Schema::hasColumn('lotes', 'saldo_disponible'));

        $this->expectException(LogicException::class);
        $fila = SaldoLote::query()->firstOrFail();
        $fila->save();
    }

    public function test_h1_registrar_medicamento_y_rechazar_duplicado_con_problem_details(): void
    {
        $this->postJson('/api/medicamentos', [
            'nombre' => 'Amoxicilina 500mg',
            'dias_aviso' => 25,
        ])->assertCreated()
            ->assertJsonPath('data.nombre', 'Amoxicilina 500mg')
            ->assertJsonPath('data.dias_aviso', 25);

        $this->postJson('/api/medicamentos', [
            'nombre' => 'Amoxicilina 500mg',
            'dias_aviso' => 20,
        ])->assertStatus(409)
            ->assertHeader('Content-Type', 'application/problem+json')
            ->assertJsonPath('code', 'RN-02')
            ->assertJsonPath('status', 409);
    }

    public function test_h2_registrar_lote_suma_y_rechaza_cantidad_invalida(): void
    {
        $med = Medicamento::query()->where('nombre', 'Paracetamol 500mg')->firstOrFail();

        $this->postJson('/api/lotes', [
            'medicamento_id' => $med->id,
            'codigo_lote' => 'LOTE-E',
            'cantidad_inicial' => 0,
            'fecha_vencimiento' => '2027-02-01',
        ])->assertStatus(422)
            ->assertHeader('Content-Type', 'application/problem+json');

        $this->postJson('/api/lotes', [
            'medicamento_id' => $med->id,
            'codigo_lote' => 'LOTE-E',
            'cantidad_inicial' => 40,
            'fecha_vencimiento' => '2027-02-01',
        ])->assertCreated()
            ->assertJsonPath('data.codigo_lote', 'LOTE-E');
    }

    public function test_h3_dispensacion_valida_descuenta_saldo_y_rechaza_exceso_o_vencido(): void
    {
        $loteA = Lote::query()->where('codigo_lote', 'LOTE-A')->firstOrFail();
        $loteD = Lote::query()->where('codigo_lote', 'LOTE-D')->firstOrFail();

        // Rechazo: lote vencido (RN-02)
        $this->postJson('/api/dispensaciones', [
            'lote_id' => $loteD->id,
            'cantidad' => 5,
            'fecha_dispensacion' => '2026-12-10',
        ])->assertStatus(409)
            ->assertHeader('Content-Type', 'application/problem+json')
            ->assertJsonPath('code', 'RN-02');

        $this->assertSame(50, (int) SaldoLote::query()->findOrFail($loteD->id)->saldo_disponible);

        // Rechazo: supera el saldo disponible (75)
        $this->postJson('/api/dispensaciones', [
            'lote_id' => $loteA->id,
            'cantidad' => 76,
            'fecha_dispensacion' => '2026-12-10',
        ])->assertStatus(409)
            ->assertHeader('Content-Type', 'application/problem+json')
            ->assertJsonPath('code', 'RN-02');

        $this->assertSame(75, (int) SaldoLote::query()->findOrFail($loteA->id)->saldo_disponible);

        // Válida: descuenta 15 -> saldo queda en 60
        $this->postJson('/api/dispensaciones', [
            'lote_id' => $loteA->id,
            'cantidad' => 15,
            'fecha_dispensacion' => '2026-12-10',
        ])->assertCreated()
            ->assertJsonPath('data.saldo_actualizado.saldo_disponible', 60);
    }

    public function test_h5_h6_h7_h8_actualizar_umbral_y_verificar_orden_por_brecha_desc(): void
    {
        $ibuprofeno = Medicamento::query()->where('nombre', 'Ibuprofeno 400mg')->firstOrFail();

        // LOTE-C vence en 45 d. Si configuramos umbral = 60 -> EN_ALERTA, brecha = 15
        $this->patchJson("/api/medicamentos/{$ibuprofeno->id}/umbral", [
            'dias_aviso' => 60,
        ])->assertOk()
            ->assertJsonPath('data.dias_aviso', 60);

        $alertas = $this->getJson('/api/alertas')->assertOk()->json('data');
        $this->assertCount(2, $alertas);
        $this->assertSame('LOTE-A', $alertas[0]['codigo_lote']);
        $this->assertSame(18, $alertas[0]['brecha']);
        $this->assertSame('LOTE-C', $alertas[1]['codigo_lote']);
        $this->assertSame(15, $alertas[1]['brecha']);

        $this->getJson('/api/resumen')
            ->assertOk()
            ->assertJsonPath('data.lotes_en_alerta', 2)
            ->assertJsonPath('data.brecha_total', 33);

        // Volver umbral a NULL -> RN-05 sin alerta nuevamente
        $this->patchJson("/api/medicamentos/{$ibuprofeno->id}/umbral", [
            'dias_aviso' => null,
        ])->assertOk()
            ->assertJsonPath('data.dias_aviso', null);

        $this->getJson('/api/resumen')
            ->assertOk()
            ->assertJsonPath('data.lotes_en_alerta', 1)
            ->assertJsonPath('data.brecha_total', 18);
    }

    public function test_pantallas_blade_responden_200(): void
    {
        $this->get('/')->assertOk()->assertSee('LOTE-A')->assertSee('18');
        $this->get('/alertas')->assertOk()->assertSee('LOTE-A')->assertDontSee('LOTE-B');
        $this->get('/medicamentos')->assertOk()->assertSee('Paracetamol 500mg');
        $this->get('/lotes')->assertOk()->assertSee('LOTE-C');
        $this->get('/dispensaciones')->assertOk()->assertSee('LOTE-D');
    }
}
