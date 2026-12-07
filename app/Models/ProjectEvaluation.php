<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['proyecto_id', 'usuario_id', 'etapa_id', 'estado_id', 'observaciones', 'evaluated_at', 'documento_proyecto_id'])]
class ProjectEvaluation extends Model
{
    protected $table = 'evaluaciones_proyecto';

    use HasFactory;
    
    protected $casts = ['evaluated_at' => 'datetime'];

    public function project(): BelongsTo { 
        return $this->belongsTo(Project::class, 'proyecto_id'); 
    }
    
    public function teacher(): BelongsTo { 
        return $this->belongsTo(User::class, 'usuario_id'); 
    }
    
    public function stage(): BelongsTo { 
        return $this->belongsTo(EvaluationStage::class, 'etapa_id'); 
    }
    
    public function status(): BelongsTo { 
        return $this->belongsTo(Status::class, 'estado_id'); 
    }

    public function document()
    {
        return $this->belongsTo(ProjectDocument::class, 'documento_proyecto_id');
    }

    /**
     * Correcciones por campo de esta evaluación específica (histórico).
     * Ahora están ancladas directamente a ProjectEvaluation.
     */
    public function fieldCorrections(): HasMany
    {
        return $this->hasMany(ProjectProtocolFieldCorrection::class, 'evaluacion_proyecto_id');
    }

    /**
     * Correcciones por campo asociadas a esta evaluación específica.
     */
    public function getFieldCorrections()
    {
        if (! $this->exists) {
            return collect();
        }

        return $this->fieldCorrections()->pluck('correccion', 'clave_marcador')->all();
    }
}
