<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['eje_tematico_id', 'tipo_criterio_id', 'nombre', 'porcentaje_peso'])]
class EvaluationCriteria extends Model
{
    protected $table = 'criterios_evaluacion';


    public function thematicAxis() { 
        return $this->belongsTo(ThematicAxis::class, 'eje_tematico_id'); 
    }
    
    public function type() { 
        return $this->belongsTo(CriteriaType::class, 'tipo_criterio_id'); 
    }
    
    public function scores() { 
        return $this->hasMany(ProjectEvaluationScore::class, 'criterio_evaluacion_id'); 
    }
}