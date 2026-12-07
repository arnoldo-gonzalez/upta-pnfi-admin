<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['proyecto_id', 'inscripcion_emisor_id', 'inscripcion_receptor_id', 'estado_id'])]
class ProjectInvitation extends Model
{
    protected $table = 'invitaciones_proyecto';

    use HasFactory;

    public function project() { 
        return $this->belongsTo(Project::class, 'proyecto_id'); 
    }
    
    public function sender() { 
        return $this->belongsTo(Enrollment::class, 'inscripcion_emisor_id'); 
    }
    
    public function receiver() { 
        return $this->belongsTo(Enrollment::class, 'inscripcion_receptor_id'); 
    }
    
    public function status() { 
        return $this->belongsTo(Status::class, 'estado_id'); 
    }
    
}