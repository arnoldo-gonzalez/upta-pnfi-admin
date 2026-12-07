<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['proyectos', 'eventos'] as $tabla) {
            if (Schema::hasTable($tabla) && Schema::hasColumn($tabla, 'title') && ! Schema::hasColumn($tabla, 'titulo')) {
                Schema::table($tabla, function ($table) {
                    $table->renameColumn('title', 'titulo');
                });
            }
        }
    }

    public function down(): void
    {
        foreach (['proyectos', 'eventos'] as $tabla) {
            if (Schema::hasTable($tabla) && Schema::hasColumn($tabla, 'titulo') && ! Schema::hasColumn($tabla, 'title')) {
                Schema::table($tabla, function ($table) {
                    $table->renameColumn('titulo', 'title');
                });
            }
        }
    }
};
