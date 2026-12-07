<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach ([['eventos', 'location', 'ubicacion'], ['registros_auditoria', 'action', 'accion'], ['actividades_academicas', 'type', 'tipo']] as [$tabla, $origen, $destino]) {
            if (Schema::hasTable($tabla) && Schema::hasColumn($tabla, $origen) && ! Schema::hasColumn($tabla, $destino)) {
                Schema::table($tabla, function ($table) use ($origen, $destino) {
                    $table->renameColumn($origen, $destino);
                });
            }
        }
    }

    public function down(): void
    {
        foreach ([['eventos', 'ubicacion', 'location'], ['registros_auditoria', 'accion', 'action'], ['actividades_academicas', 'tipo', 'type']] as [$tabla, $origen, $destino]) {
            if (Schema::hasTable($tabla) && Schema::hasColumn($tabla, $origen) && ! Schema::hasColumn($tabla, $destino)) {
                Schema::table($tabla, function ($table) use ($origen, $destino) {
                    $table->renameColumn($origen, $destino);
                });
            }
        }
    }
};
