<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $columns = [
            'justification' => 'justificacion',
            'weight_percentage' => 'porcentaje_peso',
            'file_path' => 'ruta_archivo',
            'submission_number' => 'numero_envio',
            'ip_address' => 'direccion_ip',
            'is_active' => 'activo',
            'completed_at' => 'completado_en',
            'max_team_size' => 'maximo_equipo',
            'start_date' => 'fecha_inicio',
            'end_date' => 'fecha_fin',
            'meeting_date' => 'fecha_reunion',
            'teacher_observations' => 'observaciones_docente',
            'reviewed_by' => 'revisado_por',
            'reviewed_at' => 'revisado_en',
            'approved_by' => 'aprobado_por',
            'approved_at' => 'aprobado_en',
            'visible_to_roles' => 'visible_para_roles',
            'role_links' => 'enlaces_roles',
            'placeholder_key' => 'clave_marcador',
            'correction' => 'correccion',
            'docx_path' => 'ruta_docx',
            'schema_json' => 'esquema_json',
            'created_by' => 'creado_por',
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
            'justificacion' => 'justification',
            'porcentaje_peso' => 'weight_percentage',
            'ruta_archivo' => 'file_path',
            'numero_envio' => 'submission_number',
            'direccion_ip' => 'ip_address',
            'activo' => 'is_active',
            'completado_en' => 'completed_at',
            'maximo_equipo' => 'max_team_size',
            'fecha_inicio' => 'start_date',
            'fecha_fin' => 'end_date',
            'fecha_reunion' => 'meeting_date',
            'observaciones_docente' => 'teacher_observations',
            'revisado_por' => 'reviewed_by',
            'revisado_en' => 'reviewed_at',
            'aprobado_por' => 'approved_by',
            'aprobado_en' => 'approved_at',
            'visible_para_roles' => 'visible_to_roles',
            'enlaces_roles' => 'role_links',
            'clave_marcador' => 'placeholder_key',
            'correccion' => 'correction',
            'ruta_docx' => 'docx_path',
            'esquema_json' => 'schema_json',
            'creado_por' => 'created_by',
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
