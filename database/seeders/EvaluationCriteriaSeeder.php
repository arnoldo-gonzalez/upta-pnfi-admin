<?php

namespace Database\Seeders;

use App\Models\CriteriaType;
use Illuminate\Database\Seeder;
use App\Models\EvaluationCriteria;
use App\Models\ThematicAxis;

class EvaluationCriteriaSeeder extends Seeder
{
    public function run(): void
    {
        $axes = ThematicAxis::all();
        
        // Buscamos los tipos que creamos en CriteriaTypeSeeder
        $writtenType = CriteriaType::where('nombre', 'Informe Escrito')->first();
        $technicalType = CriteriaType::where('nombre', 'Desarrollo Técnico')->first();

        // Validación de seguridad por si olvidaron correr el otro seeder
        if (!$writtenType || !$technicalType) {
            $this->command->error('Debes ejecutar CriteriaTypeSeeder primero.');
            return;
        }

        foreach ($axes as $axis) {
            
            // ==========================================
            // CRITERIOS ESCRITOS (La suma interna es 100%)
            // ==========================================
            EvaluationCriteria::firstOrCreate(
                ['eje_tematico_id' => $axis->id, 'tipo_criterio_id' => $writtenType->id, 'nombre' => 'Redacción y Ortografía'], 
                ['porcentaje_peso' => 20]
            );
            EvaluationCriteria::firstOrCreate(
                ['eje_tematico_id' => $axis->id, 'tipo_criterio_id' => $writtenType->id, 'nombre' => 'Estructura del Informe'], 
                ['porcentaje_peso' => 30]
            );
            EvaluationCriteria::firstOrCreate(
                ['eje_tematico_id' => $axis->id, 'tipo_criterio_id' => $writtenType->id, 'nombre' => 'Justificación y Alcance'], 
                ['porcentaje_peso' => 50]
            );

            // ==========================================
            // CRITERIOS TÉCNICOS (La suma interna es 100%)
            // ==========================================
            EvaluationCriteria::firstOrCreate(
                ['eje_tematico_id' => $axis->id, 'tipo_criterio_id' => $technicalType->id, 'nombre' => 'Base de Datos / Procedimientos'], 
                ['porcentaje_peso' => 40]
            );
            EvaluationCriteria::firstOrCreate(
                ['eje_tematico_id' => $axis->id, 'tipo_criterio_id' => $technicalType->id, 'nombre' => 'Módulo de Seguridad'], 
                ['porcentaje_peso' => 30]
            );
            EvaluationCriteria::firstOrCreate(
                ['eje_tematico_id' => $axis->id, 'tipo_criterio_id' => $technicalType->id, 'nombre' => 'Generación de Reportes'], 
                ['porcentaje_peso' => 30]
            );
        }
    }
}