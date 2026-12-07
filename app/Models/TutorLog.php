<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['proyecto_id', 'usuario_id', 'fecha_reunion', 'descripcion', 'ruta_archivo', 'estado_id', 'observaciones_docente', 'revisado_por', 'revisado_en'])]
class TutorLog extends Model
{
    protected $table = 'bitacoras_tutorias';

    use HasFactory;

    protected $casts = [
        'fecha_reunion' => 'date',
        'revisado_en' => 'datetime',
    ];

    public function status()
    {
        return $this->belongsTo(Status::class, 'estado_id');
    }

    public function project()
    {
        return $this->belongsTo(Project::class, 'proyecto_id');
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'revisado_por');
    }
}