<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

#[Fillable(['nombre', 'email', 'password','cedula', 'telefono', 'especialidad', 'disponibilidad', 'disponible_jurado', 'estado_id', 'maximo_proyectos_tutorados', 'pregunta_seguridad', 'respuesta_seguridad'])]
#[Hidden(['password', 'remember_token', 'respuesta_seguridad'])]
class User extends Authenticatable
{
    protected $table = 'usuarios';

    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasRoles;

    /**
     * Todo usuario nuevo nace pendiente de aprobación salvo que se indique
     * otro estado explícitamente (docentes, importaciones, etc.).
     */
    protected $attributes = [
        'estado_id' => 1,
    ];

    public function isActive(): bool
    {
        return $this->estado_id === \App\Enums\UserStatus::ACTIVE->value;
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'respuesta_seguridad' => 'hashed',
            'disponible_jurado' => 'boolean',
        ];
    }

    public function status()
    {
        return $this->belongsTo(Status::class, 'estado_id');
    }

    /**
     * Un estudiante puede haber pasado por varias inscripciones (alguien de 3 trayecto paso por el trayecto 1 y 2)
     */
    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class, 'usuario_id');
    }

    /**
     * Un docente puede tener muchas secciones asignadas.
     */
    public function taughtSections(): BelongsToMany
    {
        return $this->belongsToMany(Section::class, 'docentes_seccion', 'usuario_id', 'seccion_id')
            ->withPivot('activo')
            ->withTimestamps();
    }

    // Proyectos donde este docente es tutor
    public function tutoredProjects()
    {
        return $this->hasMany(Project::class, 'tutor_id');
    }

    // Evaluaciones asignadas a este docente
    public function assignedEvaluations()
    {
        return $this->hasMany(ProjectEvaluation::class, 'usuario_id');
    }

    // Documentos subidos por este usuario
    public function uploadedDocuments()
    {
        return $this->hasMany(ProjectDocument::class, 'usuario_id');
    }

    public function availableTutorSlots()
    {
        $currentLoad = $this->tutoredProjects()
            ->where('estado_solicitud_tutor_id', \App\Enums\TutorRequestStatus::ACCEPTED->value)
            ->count();
            
        return $this->maximo_proyectos_tutorados - $currentLoad;
    }
}
