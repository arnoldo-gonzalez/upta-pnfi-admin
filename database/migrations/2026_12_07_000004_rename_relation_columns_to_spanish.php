<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $columns = [
            'project_id' => 'proyecto_id',
            'project_document_id' => 'documento_proyecto_id',
            'project_evaluation_id' => 'evaluacion_proyecto_id',
            'evaluation_criteria_id' => 'criterio_evaluacion_id',
            'enrollment_id' => 'inscripcion_id',
            'sender_enrollment_id' => 'inscripcion_emisor_id',
            'receiver_enrollment_id' => 'inscripcion_receptor_id',
            'section_id' => 'seccion_id',
            'event_type_id' => 'tipo_evento_id',
            'document_type_id' => 'tipo_documento_id',
            'criteria_type_id' => 'tipo_criterio_id',
            'thematic_axis_id' => 'eje_tematico_id',
            'investigation_line_id' => 'linea_investigacion_id',
            'protocol_template_id' => 'plantilla_protocolo_id',
            'academic_term_id' => 'trimestre_academico_id',
            'section_teacher_id' => 'docente_seccion_id',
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
            'proyecto_id' => 'project_id',
            'documento_proyecto_id' => 'project_document_id',
            'evaluacion_proyecto_id' => 'project_evaluation_id',
            'criterio_evaluacion_id' => 'evaluation_criteria_id',
            'inscripcion_id' => 'enrollment_id',
            'inscripcion_emisor_id' => 'sender_enrollment_id',
            'inscripcion_receptor_id' => 'receiver_enrollment_id',
            'seccion_id' => 'section_id',
            'tipo_evento_id' => 'event_type_id',
            'tipo_documento_id' => 'document_type_id',
            'tipo_criterio_id' => 'criteria_type_id',
            'eje_tematico_id' => 'thematic_axis_id',
            'linea_investigacion_id' => 'investigation_line_id',
            'plantilla_protocolo_id' => 'protocol_template_id',
            'trimestre_academico_id' => 'academic_term_id',
            'docente_seccion_id' => 'section_teacher_id',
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
            'permisos',
            'plantillas_protocolo',
            'proyectos',
            'puntajes_evaluacion',
            'registros_auditoria',
            'respuestas_protocolo',
            'roles',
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
