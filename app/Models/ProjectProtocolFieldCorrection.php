<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['documento_proyecto_id', 'clave_marcador', 'correccion', 'evaluador_id', 'evaluacion_proyecto_id'])]
    class ProjectProtocolFieldCorrection extends Model
    {
    protected $table = 'correcciones_campos_protocolo';

        public function projectDocument(): BelongsTo { 
            return $this->belongsTo(ProjectDocument::class, 'documento_proyecto_id'); 
        }

        public function projectEvaluation(): BelongsTo { 
            return $this->belongsTo(ProjectEvaluation::class, 'evaluacion_proyecto_id'); 
        }

        public function evaluator(): BelongsTo { 
            return $this->belongsTo(User::class, 'evaluador_id'); 
        }
    }
