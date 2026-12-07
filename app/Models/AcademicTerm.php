<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['nombre', 'periodo', 'fecha_inicio', 'fecha_fin'])]
class AcademicTerm extends Model
{
    protected $table = 'trimestres_academicos';

    protected $casts = ['fecha_inicio' => 'date', 'fecha_fin' => 'date'];

    public function activities() { 
        return $this->hasMany(AcademicActivity::class, 'trimestre_academico_id'); 
    }
    
    // Saber si estamos en este trimestre
    public static function current()
    {
        return self::where('fecha_inicio', '<=', now())->where('fecha_fin', '>=', now())->first();
    }
}
