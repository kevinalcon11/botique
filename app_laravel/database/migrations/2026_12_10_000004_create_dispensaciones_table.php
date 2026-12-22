<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('dispensaciones')) {
            return;
        }

        Schema::create('dispensaciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lote_id')->constrained('lotes');
            $table->integer('cantidad');
            $table->date('fecha_dispensacion');
            $table->string('observacion', 255)->nullable();
            $table->timestamps();
        });

        if (DB::getDriverName() === 'mysql') {
            DB::statement(
                'ALTER TABLE dispensaciones ADD CONSTRAINT chk_disp_cantidad CHECK (cantidad > 0)'
            );
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('dispensaciones');
    }
};
