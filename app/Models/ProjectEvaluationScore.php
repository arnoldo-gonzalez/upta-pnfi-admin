<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['proyecto_id', 'criterio_evaluacion_id', 'puntaje'])]
class ProjectEvaluationScore extends Model
{
    protected $table = 'puntajes_evaluacion';

    use HasFactory;

    public function project() { 
        return $this->belongsTo(Project::class, 'proyecto_id'); 
    }
    
    public function criteria() { 
        return $this->belongsTo(EvaluationCriteria::class, 'criterio_evaluacion_id'); 
    }
}