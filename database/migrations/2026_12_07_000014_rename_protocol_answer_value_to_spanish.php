<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('respuestas_protocolo') && Schema::hasColumn('respuestas_protocolo', 'value') && ! Schema::hasColumn('respuestas_protocolo', 'valor')) {
            Schema::table('respuestas_protocolo', function ($table) {
                $table->renameColumn('value', 'valor');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('respuestas_protocolo') && Schema::hasColumn('respuestas_protocolo', 'valor') && ! Schema::hasColumn('respuestas_protocolo', 'value')) {
            Schema::table('respuestas_protocolo', function ($table) {
                $table->renameColumn('valor', 'value');
            });
        }
    }
};
