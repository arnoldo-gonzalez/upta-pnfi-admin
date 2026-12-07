<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach ([['secciones', 'period', 'periodo'], ['trimestres_academicos', 'period', 'periodo'], ['trayectos', 'number', 'numero']] as [$tabla, $origen, $destino]) {
            if (Schema::hasTable($tabla) && Schema::hasColumn($tabla, $origen) && ! Schema::hasColumn($tabla, $destino)) {
                Schema::table($tabla, function ($table) use ($origen, $destino) {
                    $table->renameColumn($origen, $destino);
                });
            }
        }
    }

    public function down(): void
    {
        foreach ([['secciones', 'periodo', 'period'], ['trimestres_academicos', 'periodo', 'period'], ['trayectos', 'numero', 'number']] as [$tabla, $origen, $destino]) {
            if (Schema::hasTable($tabla) && Schema::hasColumn($tabla, $origen) && ! Schema::hasColumn($tabla, $destino)) {
                Schema::table($tabla, function ($table) use ($origen, $destino) {
                    $table->renameColumn($origen, $destino);
                });
            }
        }
    }
};
