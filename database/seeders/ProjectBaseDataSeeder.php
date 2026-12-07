<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DocumentType;
use App\Models\EvaluationStage;
use App\Models\InvestigationLine;
use App\Models\ThematicAxis;
use App\Models\Trayecto;
use App\Models\TutorRequestStatus;

class ProjectBaseDataSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Tipos de documentos
        DocumentType::firstOrCreate(['nombre' => 'Protocolo']);
        DocumentType::firstOrCreate(['nombre' => 'Carta de Aceptación']);
        DocumentType::firstOrCreate(['nombre' => 'Minuta de Tutoría']);
        DocumentType::firstOrCreate(['nombre' => 'Informe Final']);

        // 2. Etapas de evaluación
        EvaluationStage::firstOrCreate(['nombre' => 'Protocolo']);
        EvaluationStage::firstOrCreate(['nombre' => 'Predefensa']);
        EvaluationStage::firstOrCreate(['nombre' => 'Defensa Final']);

        $trayectos = Trayecto::all();

        foreach ($trayectos as $trayecto) {
            if ($trayecto->numero == 1) {
                $eje = ThematicAxis::firstOrCreate(['nombre' => 'Soporte Técnico y Atención al Usuario', 'trayecto_id' => $trayecto->id]);
                InvestigationLine::firstOrCreate(['nombre' => 'Mantenimiento de Equipos', 'eje_tematico_id' => $eje->id]);
                InvestigationLine::firstOrCreate(['nombre' => 'Reparación de Hardware', 'eje_tematico_id' => $eje->id]);
            } elseif ($trayecto->numero == 2) {
                $eje = ThematicAxis::firstOrCreate(['nombre' => 'Desarrollo de Software y Redes', 'trayecto_id' => $trayecto->id]);
                InvestigationLine::firstOrCreate(['nombre' => 'Desarrollo Web', 'eje_tematico_id' => $eje->id]);
                InvestigationLine::firstOrCreate(['nombre' => 'Redes', 'eje_tematico_id' => $eje->id]);
            } elseif ($trayecto->numero == 3) {
                $eje = ThematicAxis::firstOrCreate(['nombre' => 'Desarrollo de Soluciones Informáticas', 'trayecto_id' => $trayecto->id]);
                InvestigationLine::firstOrCreate(['nombre' => 'Software a Medida', 'eje_tematico_id' => $eje->id]);
                InvestigationLine::firstOrCreate(['nombre' => 'Aplicaciones Móviles', 'eje_tematico_id' => $eje->id]);
            } elseif ($trayecto->numero == 4) {
                $eje = ThematicAxis::firstOrCreate(['nombre' => 'Gestión e Implantación del Software', 'trayecto_id' => $trayecto->id]);
                InvestigationLine::firstOrCreate(['nombre' => 'Implantación de Sistemas', 'eje_tematico_id' => $eje->id]);
                InvestigationLine::firstOrCreate(['nombre' => 'Auditoría de Software', 'eje_tematico_id' => $eje->id]);
            }
        }

        // 4. Estados de la solicitud de tutoría
        TutorRequestStatus::firstOrCreate(['id' => 1, 'nombre' => 'sin_solicitud']);
        TutorRequestStatus::firstOrCreate(['id' => 2, 'nombre' => 'pendiente']);
        TutorRequestStatus::firstOrCreate(['id' => 3, 'nombre' => 'aceptada']);
        TutorRequestStatus::firstOrCreate(['id' => 4, 'nombre' => 'rechazada']);
    }
}