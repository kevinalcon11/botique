<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('medicamentos')) {
            return;
        }

        Schema::create('medicamentos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 150)->unique();
            $table->integer('dias_aviso')->nullable();
            $table->timestamps();
        });

        if (DB::getDriverName() === 'mysql') {
            DB::statement(
                'ALTER TABLE medicamentos ADD CONSTRAINT chk_med_dias_aviso CHECK (dias_aviso IS NULL OR dias_aviso > 0)'
            );
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('medicamentos');
    }
};
