<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['titulo', 'descripcion', 'fecha_inicio', 'ubicacion', 'proyecto_id', 'tipo_evento_id', 'visible_para_roles', 'enlaces_roles'])]
class Event extends Model
{
    protected $table = 'eventos';

    use HasFactory;
    protected $casts = [
        'fecha_inicio' => 'datetime',
        'visible_para_roles' => 'array',
        'enlaces_roles' => 'array',
    ];

    public function type()
    {
        return $this->belongsTo(EventType::class, 'tipo_evento_id');
    }

    public function project()
    {
        return $this->belongsTo(Project::class, 'proyecto_id');
    }
}