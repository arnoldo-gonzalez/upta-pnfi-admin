<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'titulo', 'codigo', 'linea_investigacion_id', 'justificacion', 'estado_id', 
    'seccion_id', 'docente_seccion_id',
    'permitir_envio_tardio',
    'tutor_id', 'estado_solicitud_tutor_id',
    'nota_escrita', 'nota_tecnica', 'estado_evaluacion_tutor_id'
])]
class Project extends Model
{
    protected $table = 'proyectos';

    use HasFactory;

    protected $casts = [
        'permitir_envio_tardio' => 'boolean',
        'nota_escrita' => 'float',
        'nota_tecnica' => 'float',
    ];

    public function status(): BelongsTo { 
        return $this->belongsTo(Status::class, 'estado_id'); 
    }

    public function lateSubmissionRequests()
    {
        return $this->hasMany(LateSubmissionRequest::class, 'proyecto_id');
    }

    public function section(): BelongsTo { 
        return $this->belongsTo(Section::class, 'seccion_id'); 
    }

    public function tutor(): BelongsTo { 
        return $this->belongsTo(User::class, 'tutor_id'); 
    }
    
    public function documents(): HasMany { 
        return $this->hasMany(ProjectDocument::class, 'proyecto_id'); 
    }

    public function evaluationScores()
    {
        return $this->hasMany(ProjectEvaluationScore::class, 'proyecto_id');
    }

    public function tutorEvaluationStatus() {
        return $this->belongsTo(Status::class, 'estado_evaluacion_tutor_id');
    }

    public function evaluations(): HasMany { 
        return $this->hasMany(ProjectEvaluation::class, 'proyecto_id'); 
    }

    public function students(): HasMany { 
        return $this->hasMany(ProjectStudent::class, 'proyecto_id'); 
    }

    public function investigationLine(): BelongsTo { 
        return $this->belongsTo(InvestigationLine::class, 'linea_investigacion_id'); 
    }

    public function tutorRequestStatus(): BelongsTo { 
        return $this->belongsTo(TutorRequestStatus::class, 'estado_solicitud_tutor_id'); 
    }
    
    public function advisor(): BelongsTo
    {
        return $this->belongsTo(SectionTeacher::class, 'docente_seccion_id');
    }

    public function tutorLogs()
    {
        return $this->hasMany(TutorLog::class, 'proyecto_id');
    }

    public function invitations()
    {
        return $this->hasMany(ProjectInvitation::class, 'proyecto_id');
    }
}
