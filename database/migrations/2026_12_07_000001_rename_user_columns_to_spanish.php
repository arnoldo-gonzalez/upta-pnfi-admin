<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $columns = [
            'credential' => 'cedula',
            'phone' => 'telefono',
            'specialty' => 'especialidad',
            'availability' => 'disponibilidad',
            'jury_available' => 'disponible_jurado',
            'max_tutored_projects' => 'maximo_proyectos_tutorados',
            'security_question' => 'pregunta_seguridad',
            'security_answer' => 'respuesta_seguridad',
        ];

        foreach ($columns as $origen => $destino) {
            if (Schema::hasColumn('usuarios', $origen) && ! Schema::hasColumn('usuarios', $destino)) {
                Schema::table('usuarios', function ($table) use ($origen, $destino) {
                    $table->renameColumn($origen, $destino);
                });
            }
        }
    }

    public function down(): void
    {
        $columns = [
            'cedula' => 'credential',
            'telefono' => 'phone',
            'especialidad' => 'specialty',
            'disponibilidad' => 'availability',
            'disponible_jurado' => 'jury_available',
            'maximo_proyectos_tutorados' => 'max_tutored_projects',
            'pregunta_seguridad' => 'security_question',
            'respuesta_seguridad' => 'security_answer',
        ];

        foreach ($columns as $origen => $destino) {
            if (Schema::hasColumn('usuarios', $origen) && ! Schema::hasColumn('usuarios', $destino)) {
                Schema::table('usuarios', function ($table) use ($origen, $destino) {
                    $table->renameColumn($origen, $destino);
                });
            }
        }
    }
};
