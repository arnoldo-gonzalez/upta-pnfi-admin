<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['usuario_id', 'seccion_id', 'activo','completado_en'])]
class Enrollment extends Model
{
    protected $table = 'inscripciones';


    protected $casts = [
        'activo' => 'boolean',
        'completado_en' => 'datetime',
    ];

    // Una inscripción pertenece a un estudiante
    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    // Una inscripción pertenece a una sección
    public function section(): BelongsTo
    {
        return $this->belongsTo(Section::class, 'seccion_id');
    }

    public function projectStudents()
    {
        return $this->hasMany(ProjectStudent::class, 'inscripcion_id');
    }

    public function receivedInvitations()
    {
        return $this->hasMany(ProjectInvitation::class, 'inscripcion_receptor_id');
    }

    public function sentInvitations()
    {
        return $this->hasMany(ProjectInvitation::class, 'inscripcion_emisor_id');
    }
}