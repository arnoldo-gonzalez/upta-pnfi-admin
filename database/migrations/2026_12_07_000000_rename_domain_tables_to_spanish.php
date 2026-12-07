<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $tables = [
            'academic_activities' => 'actividades_academicas',
            'academic_terms' => 'trimestres_academicos',
            'audit_logs' => 'registros_auditoria',
            'criteria_types' => 'tipos_criterio',
            'document_types' => 'tipos_documento',
            'enrollments' => 'inscripciones',
            'evaluation_criterias' => 'criterios_evaluacion',
            'evaluation_stages' => 'etapas_evaluacion',
            'event_types' => 'tipos_evento',
            'events' => 'eventos',
            'investigation_lines' => 'lineas_investigacion',
            'late_submission_requests' => 'solicitudes_prorroga',
            'model_has_permissions' => 'modelo_tiene_permisos',
            'model_has_roles' => 'modelo_tiene_roles',
            'permissions' => 'permisos',
            'project_documents' => 'documentos_proyecto',
            'project_evaluation_scores' => 'puntajes_evaluacion',
            'project_evaluations' => 'evaluaciones_proyecto',
            'project_invitations' => 'invitaciones_proyecto',
            'project_protocol_answers' => 'respuestas_protocolo',
            'project_protocol_field_corrections' => 'correcciones_campos_protocolo',
            'project_students' => 'estudiantes_proyecto',
            'projects' => 'proyectos',
            'protocol_templates' => 'plantillas_protocolo',
            'role_has_permissions' => 'roles_tienen_permisos',
            'section_teacher' => 'docentes_seccion',
            'sections' => 'secciones',
            'statuses' => 'estados',
            'thematic_axes' => 'ejes_tematicos',
            'tutor_logs' => 'bitacoras_tutorias',
            'tutor_request_statuses' => 'estados_solicitud_tutor',
            'users' => 'usuarios',
        ];

        foreach ($tables as $origen => $destino) {
            if (Schema::hasTable($origen) && ! Schema::hasTable($destino)) {
                Schema::rename($origen, $destino);
            }
        }
    }

    public function down(): void
    {
        $tables = [
            'actividades_academicas' => 'academic_activities',
            'trimestres_academicos' => 'academic_terms',
            'registros_auditoria' => 'audit_logs',
            'tipos_criterio' => 'criteria_types',
            'tipos_documento' => 'document_types',
            'inscripciones' => 'enrollments',
            'criterios_evaluacion' => 'evaluation_criterias',
            'etapas_evaluacion' => 'evaluation_stages',
            'tipos_evento' => 'event_types',
            'eventos' => 'events',
            'lineas_investigacion' => 'investigation_lines',
            'solicitudes_prorroga' => 'late_submission_requests',
            'modelo_tiene_permisos' => 'model_has_permissions',
            'modelo_tiene_roles' => 'model_has_roles',
            'permisos' => 'permissions',
            'documentos_proyecto' => 'project_documents',
            'puntajes_evaluacion' => 'project_evaluation_scores',
            'evaluaciones_proyecto' => 'project_evaluations',
            'invitaciones_proyecto' => 'project_invitations',
            'respuestas_protocolo' => 'project_protocol_answers',
            'correcciones_campos_protocolo' => 'project_protocol_field_corrections',
            'estudiantes_proyecto' => 'project_students',
            'proyectos' => 'projects',
            'plantillas_protocolo' => 'protocol_templates',
            'roles_tienen_permisos' => 'role_has_permissions',
            'docentes_seccion' => 'section_teacher',
            'secciones' => 'sections',
            'estados' => 'statuses',
            'ejes_tematicos' => 'thematic_axes',
            'bitacoras_tutorias' => 'tutor_logs',
            'estados_solicitud_tutor' => 'tutor_request_statuses',
            'usuarios' => 'users',
        ];

        foreach ($tables as $origen => $destino) {
            if (Schema::hasTable($origen) && ! Schema::hasTable($destino)) {
                Schema::rename($origen, $destino);
            }
        }
    }
};
