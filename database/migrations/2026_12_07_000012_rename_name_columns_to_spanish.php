<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach ($this->tables() as $tabla) {
            if (Schema::hasTable($tabla) && Schema::hasColumn($tabla, 'name') && ! Schema::hasColumn($tabla, 'nombre')) {
                Schema::table($tabla, function ($table) {
                    $table->renameColumn('name', 'nombre');
                });
            }
        }
    }

    public function down(): void
    {
        foreach ($this->tables() as $tabla) {
            if (Schema::hasTable($tabla) && Schema::hasColumn($tabla, 'nombre') && ! Schema::hasColumn($tabla, 'name')) {
                Schema::table($tabla, function ($table) {
                    $table->renameColumn('nombre', 'name');
                });
            }
        }
    }

    private function tables(): array
    {
        return [
            'actividades_academicas',
            'criterios_evaluacion',
            'ejes_tematicos',
            'estados',
            'estados_solicitud_tutor',
            'etapas_evaluacion',
            'lineas_investigacion',
            'secciones',
            'tipos_criterio',
            'tipos_documento',
            'tipos_evento',
            'trayectos',
            'trimestres_academicos',
            'usuarios',
        ];
    }
};
