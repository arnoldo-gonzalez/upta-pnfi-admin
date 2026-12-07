<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['proyecto_id', 'inscripcion_id'])]
class ProjectStudent extends Model
{
    protected $table = 'estudiantes_proyecto';

    use HasFactory;

    public function project(): BelongsTo { 
        return $this->belongsTo(Project::class, 'proyecto_id'); 
    }

    public function enrollment(): BelongsTo { 
        return $this->belongsTo(Enrollment::class, 'inscripcion_id'); 
    }

}