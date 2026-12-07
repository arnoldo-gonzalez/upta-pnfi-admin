<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'nombre',
    'trayecto_id',
    'maximo_equipo',
    'periodo',
    'activo'
])]
class Section extends Model
{
    protected $table = 'secciones';

    use HasFactory;

    public function trayecto(): BelongsTo
    {
        return $this->belongsTo(Trayecto::class);
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class, 'seccion_id');
    }

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class, 'seccion_id');
    }

    public function teachers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'docentes_seccion', 'seccion_id', 'usuario_id')
            ->withPivot('activo')
            ->withTimestamps();
    }

    public function activeTeacher()
    {
        return $this->belongsToMany(User::class, 'docentes_seccion', 'seccion_id', 'usuario_id')
            ->wherePivot('activo', true)
            ->withPivot('id', 'activo')
        ->withTimestamps();
    }
}