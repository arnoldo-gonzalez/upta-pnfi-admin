<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['trimestre_academico_id', 'nombre', 'tipo', 'fecha_inicio', 'fecha_fin'])]
class AcademicActivity extends Model
{
    protected $table = 'actividades_academicas';

    protected $casts = ['fecha_inicio' => 'date', 'fecha_fin' => 'date'];

    public function term() { 
        return $this->belongsTo(AcademicTerm::class, 'trimestre_academico_id'); 
    }

    // Helper para validar si una actividad está abierta.
    // Se busca la ventana vigente (varias pueden existir, una por trimestre) y
    // se incluye el día completo de cierre.
    public static function isOpen($type)
    {
        $activity = self::query()
            ->where('tipo', $type)
            ->whereDate('fecha_inicio', '<=', now()->toDateString())
            ->whereDate('fecha_fin', '>=', now()->toDateString())
            ->latest('fecha_inicio')
            ->first();

        if (! $activity) {
            return false; // Sin ventana vigente, cerrada por defecto.
        }

        return now()->betweenIncluded(
            $activity->fecha_inicio->copy()->startOfDay(),
            $activity->fecha_fin->copy()->endOfDay()
        );
    }
}
