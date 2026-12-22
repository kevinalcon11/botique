<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('configuracion_dss')) {
            return;
        }

        Schema::create('configuracion_dss', function (Blueprint $table) {
            $table->string('clave', 50)->primary();
            $table->date('valor_fecha');
            $table->string('descripcion', 255)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('configuracion_dss');
    }
};
