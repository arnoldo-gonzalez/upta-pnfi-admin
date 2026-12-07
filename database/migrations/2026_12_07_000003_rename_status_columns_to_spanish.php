<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $columns = [
            'status_id' => 'estado_id',
            'tutor_request_status_id' => 'estado_solicitud_tutor_id',
            'tutor_evaluation_status_id' => 'estado_evaluacion_tutor_id',
            'stage_id' => 'etapa_id',
        ];

        foreach ($columns as $origen => $destino) {
            foreach ($this->tables() as $tabla) {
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
            'estado_id' => 'status_id',
            'estado_solicitud_tutor_id' => 'tutor_request_status_id',
            'estado_evaluacion_tutor_id' => 'tutor_evaluation_status_id',
            'etapa_id' => 'stage_id',
        ];

        foreach ($columns as $origen => $destino) {
            foreach ($this->tables() as $tabla) {
                if (Schema::hasTable($tabla) && Schema::hasColumn($tabla, $origen) && ! Schema::hasColumn($tabla, $destino)) {
                    Schema::table($tabla, function ($table) use ($origen, $destino) {
                        $table->renameColumn($origen, $destino);
                    });
                }
            }
        }
    }

    private function tables(): array
    {
        return [
            'bitacoras_tutorias',
            'evaluaciones_proyecto',
            'invitaciones_proyecto',
            'proyectos',
            'solicitudes_prorroga',
            'usuarios',
        ];
    }
};
