<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $columns = [
            'score' => 'puntaje',
            'code' => 'codigo',
            'description' => 'descripcion',
        ];

        foreach ($columns as $origen => $destino) {
            foreach (['puntajes_evaluacion', 'proyectos', 'eventos', 'bitacoras_tutorias', 'registros_auditoria'] as $tabla) {
                if (Schema::hasTable($tabla) && Schema::hasColumn($tabla, $origen) && ! Schema::hasColumn($tabla, $destino)) {
                    Schema::table($tabla, function ($table) use ($origen, $destino) {
                        $table->renameColumn($origen, $destino);
                    });
                }
            }
        }
    }

    public function down(): void
    {
        $columns = [
            'puntaje' => 'score',
            'codigo' => 'code',
            'descripcion' => 'description',
        ];

        foreach ($columns as $origen => $destino) {
            foreach (['puntajes_evaluacion', 'proyectos', 'eventos', 'bitacoras_tutorias', 'registros_auditoria'] as $tabla) {
                if (Schema::hasTable($tabla) && Schema::hasColumn($tabla, $origen) && ! Schema::hasColumn($tabla, $destino)) {
                    Schema::table($tabla, function ($table) use ($origen, $destino) {
                        $table->renameColumn($origen, $destino);
                    });
                }
            }
        }
    }
};
