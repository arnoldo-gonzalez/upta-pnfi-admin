<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $columns = [
            'written_score' => 'nota_escrita',
            'technical_score' => 'nota_tecnica',
            'allow_late_submission' => 'permitir_envio_tardio',
            'evaluator_id' => 'evaluador_id',
            'observations' => 'observaciones',
            'reason' => 'motivo',
        ];

        foreach ($columns as $origen => $destino) {
            foreach (['proyectos', 'evaluaciones_proyecto', 'correcciones_campos_protocolo', 'solicitudes_prorroga'] as $tabla) {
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
            'nota_escrita' => 'written_score',
            'nota_tecnica' => 'technical_score',
            'permitir_envio_tardio' => 'allow_late_submission',
            'evaluador_id' => 'evaluator_id',
            'observaciones' => 'observations',
            'motivo' => 'reason',
        ];

        foreach ($columns as $origen => $destino) {
            foreach (['proyectos', 'evaluaciones_proyecto', 'correcciones_campos_protocolo', 'solicitudes_prorroga'] as $tabla) {
                if (Schema::hasTable($tabla) && Schema::hasColumn($tabla, $origen) && ! Schema::hasColumn($tabla, $destino)) {
                    Schema::table($tabla, function ($table) use ($origen, $destino) {
                        $table->renameColumn($origen, $destino);
                    });
                }
            }
        }
    }
};
