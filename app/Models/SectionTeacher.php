<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['usuario_id', 'seccion_id', 'activo'])]
class SectionTeacher extends Model
{
    use HasFactory;
    
    protected $table = 'docentes_seccion';


    public function teacher() { 
        return $this->belongsTo(User::class, 'usuario_id'); 
    }
    
    public function section() { 
        return $this->belongsTo(Section::class, 'seccion_id'); 
    }
    
    public function projects() { 
        return $this->hasMany(Project::class, 'docente_seccion_id'); 
    }
    
}