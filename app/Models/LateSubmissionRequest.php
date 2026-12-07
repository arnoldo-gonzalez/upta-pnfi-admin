<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'proyecto_id', 'usuario_id', 'motivo', 'estado_id', 'aprobado_por', 'aprobado_en'
])]
class LateSubmissionRequest extends Model
{
    protected $table = 'solicitudes_prorroga';


    protected $casts = [
        'aprobado_en' => 'datetime',
    ];

    // Relación con el estado
    public function status()
    {
        return $this->belongsTo(Status::class, 'estado_id');
    }

    /**
     * Relación: La solicitud pertenece a un proyecto.
     */
    public function project()
    {
        return $this->belongsTo(Project::class, 'proyecto_id');
    }

    /**
     * Relación: La solicitud fue hecha por un usuario (estudiante).
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }
}
