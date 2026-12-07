<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach ($this->tables() as $tabla) {
            foreach (['created_at' => 'creado_en', 'updated_at' => 'actualizado_en'] as $origen => $destino) {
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
        foreach ($this->tables() as $tabla) {
            foreach (['creado_en' => 'created_at', 'actualizado_en' => 'updated_at'] as $origen => $destino) {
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
            'actividades_academicas',
            'bitacoras_tutorias',
            'correcciones_campos_protocolo',
            'criterios_evaluacion',
            'docentes_seccion',
            'documentos_proyecto',
            'ejes_tematicos',
            'estados',
            'estados_solicitud_tutor',
            'estudiantes_proyecto',
            'etapas_evaluacion',
            'evaluaciones_proyecto',
            'eventos',
            'inscripciones',
            'invitaciones_proyecto',
            'lineas_investigacion',
            'plantillas_protocolo',
            'proyectos',
            'puntajes_evaluacion',
            'registros_auditoria',
            'respuestas_protocolo',
            'secciones',
            'solicitudes_prorroga',
            'tipos_criterio',
            'tipos_documento',
            'tipos_evento',
            'trayectos',
            'trimestres_academicos',
            'usuarios',
        ];
    }
};
