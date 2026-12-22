<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('lotes')) {
            return;
        }

        Schema::create('lotes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('medicamento_id')->constrained('medicamentos');
            $table->string('codigo_lote', 50);
            $table->integer('cantidad_inicial');
            $table->date('fecha_vencimiento');
            $table->timestamps();

            $table->unique(['medicamento_id', 'codigo_lote'], 'uq_lote_codigo');
        });

        if (DB::getDriverName() === 'mysql') {
            DB::statement(
                'ALTER TABLE lotes ADD CONSTRAINT chk_lote_cantidad CHECK (cantidad_inicial > 0)'
            );
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('lotes');
    }
};
