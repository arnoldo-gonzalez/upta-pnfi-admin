<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['nombre', 'trayecto_id'])]
class ThematicAxis extends Model
{
    protected $table = 'ejes_tematicos';

    public function trayecto() { 
        return $this->belongsTo(Trayecto::class); 
    }

    public function investigationLines() { 
        return $this->hasMany(InvestigationLine::class, 'eje_tematico_id'); 
    }

    /**
     * Relación: Un Eje Temático tiene muchos criterios de evaluación.
     */
    public function evaluationCriteria()
    {
        return $this->hasMany(EvaluationCriteria::class, 'eje_tematico_id');
    }
}
