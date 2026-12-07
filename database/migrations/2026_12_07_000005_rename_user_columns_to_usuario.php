<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach ($this->tables() as $tabla) {
            if (Schema::hasTable($tabla) && Schema::hasColumn($tabla, 'user_id') && ! Schema::hasColumn($tabla, 'usuario_id')) {
                Schema::table($tabla, function ($table) {
                    $table->renameColumn('user_id', 'usuario_id');
                });
            }
        }
    }

    public function down(): void
    {
        foreach ($this->tables() as $tabla) {
            if (Schema::hasTable($tabla) && Schema::hasColumn($tabla, 'usuario_id') && ! Schema::hasColumn($tabla, 'user_id')) {
                Schema::table($tabla, function ($table) {
                    $table->renameColumn('usuario_id', 'user_id');
                });
            }
        }
    }

    private function tables(): array
    {
        return [
            'bitacoras_tutorias',
            'docentes_seccion',
            'documentos_proyecto',
            'evaluaciones_proyecto',
            'inscripciones',
            'registros_auditoria',
            'solicitudes_prorroga',
        ];
    }
};
